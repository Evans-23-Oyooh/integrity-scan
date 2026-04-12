"""
VIDEO TO AUDIO CONVERTER — SELF-CONTAINED, NO SYSTEM FFMPEG NEEDED
====================================================================

Uses imageio-ffmpeg which bundles its own static FFmpeg binary.
No system installation required. Works on Windows, Linux, macOS.
No admin rights needed.

Install:  pip install imageio-ffmpeg fastapi uvicorn python-multipart
Run:      python video_converter.py
Port:     8008

Supported input:  mp4, avi, mov, mkv, webm, flv, wmv, 3gp, mpeg, mpg
Supported output: mp3, wav, aac, ogg, flac, m4a
"""

from __future__ import annotations

import logging
import os
import shutil
import subprocess
import tempfile
import uuid
from pathlib import Path
from typing import Optional

import imageio_ffmpeg
from fastapi import FastAPI, File, Form, HTTPException, UploadFile
from fastapi.responses import FileResponse
from pydantic import BaseModel

logging.basicConfig(level=logging.INFO, format="%(asctime)s %(levelname)s %(message)s")
logger = logging.getLogger(__name__)

app = FastAPI(title="Video to Audio Converter", version="1.0.0")

# ── FFmpeg binary (bundled via imageio-ffmpeg, no system install needed) ──────
FFMPEG_BIN = imageio_ffmpeg.get_ffmpeg_exe()
logger.info(f"FFmpeg binary: {FFMPEG_BIN}")

# Temp directory for conversions
TEMP_DIR = Path(tempfile.gettempdir()) / "integrityscan_conversions"
TEMP_DIR.mkdir(exist_ok=True)

# ── Supported formats ─────────────────────────────────────────────────────────

ALLOWED_INPUT  = {"mp4", "avi", "mov", "mkv", "webm", "flv", "wmv", "3gp", "mpeg", "mpg"}
ALLOWED_OUTPUT = {"mp3", "wav", "aac", "ogg", "flac", "m4a"}

MIME_TYPES = {
    "mp3":  "audio/mpeg",
    "wav":  "audio/wav",
    "aac":  "audio/aac",
    "ogg":  "audio/ogg",
    "flac": "audio/flac",
    "m4a":  "audio/mp4",
}

# ── Quality presets ───────────────────────────────────────────────────────────

QUALITY_FLAGS: dict[str, dict[str, list[str]]] = {
    "mp3": {
        "low":    ["-q:a", "9"],
        "medium": ["-q:a", "4"],
        "high":   ["-q:a", "0"],
    },
    "wav": {
        "low":    [],
        "medium": [],
        "high":   [],
    },
    "aac": {
        "low":    ["-b:a", "96k"],
        "medium": ["-b:a", "128k"],
        "high":   ["-b:a", "256k"],
    },
    "ogg": {
        "low":    ["-q:a", "1"],
        "medium": ["-q:a", "4"],
        "high":   ["-q:a", "8"],
    },
    "flac": {
        "low":    ["-compression_level", "1"],
        "medium": ["-compression_level", "5"],
        "high":   ["-compression_level", "8"],
    },
    "m4a": {
        "low":    ["-b:a", "96k"],
        "medium": ["-b:a", "128k"],
        "high":   ["-b:a", "256k"],
    },
}

# ── Core conversion ───────────────────────────────────────────────────────────

def convert_video_to_audio(
    input_path: str,
    output_format: str,
    quality: str = "medium",
) -> str:
    """
    Convert a video file to audio using the bundled FFmpeg binary.
    Returns the path to the output audio file.
    Raises RuntimeError on failure.
    """
    output_format = output_format.lower()
    quality       = quality.lower()

    if output_format not in ALLOWED_OUTPUT:
        raise ValueError(f"Unsupported output format: {output_format}")
    if quality not in ("low", "medium", "high"):
        quality = "medium"

    output_path = str(TEMP_DIR / f"{uuid.uuid4().hex}.{output_format}")

    flags = QUALITY_FLAGS.get(output_format, {}).get(quality, [])

    cmd = [
        FFMPEG_BIN,
        "-y",                        # overwrite output without asking
        "-i", input_path,            # input file
        "-vn",                       # strip video stream
        "-ar", "44100",              # audio sample rate
        "-ac", "2",                  # stereo
        *flags,                      # quality flags
        output_path,
    ]

    logger.info(f"Running: {' '.join(cmd)}")

    result = subprocess.run(
        cmd,
        capture_output=True,
        text=True,
        timeout=3600,
    )

    if result.returncode != 0 or not Path(output_path).exists():
        error_tail = (result.stderr or "")[-500:]
        logger.error(f"FFmpeg failed:\n{error_tail}")
        raise RuntimeError(f"Conversion failed: {error_tail}")

    size_kb = Path(output_path).stat().st_size // 1024
    logger.info(f"Conversion complete: {output_path} ({size_kb} KB)")
    return output_path


def get_video_info(input_path: str) -> dict:
    """Get basic video metadata using ffprobe (bundled with imageio-ffmpeg)."""
    try:
        # imageio-ffmpeg ships ffprobe alongside ffmpeg
        ffprobe = FFMPEG_BIN.replace("ffmpeg", "ffprobe")
        if not Path(ffprobe).exists():
            # Some builds use the same binary with different args
            ffprobe = FFMPEG_BIN

        result = subprocess.run(
            [
                ffprobe, "-v", "quiet",
                "-print_format", "json",
                "-show_format", "-show_streams",
                input_path,
            ],
            capture_output=True, text=True, timeout=30,
        )

        if result.returncode == 0:
            import json
            data     = json.loads(result.stdout)
            fmt      = data.get("format", {})
            duration = float(fmt.get("duration", 0))
            size     = int(fmt.get("size", 0))
            return {
                "duration_seconds": round(duration, 1),
                "duration_formatted": f"{int(duration // 60)}:{int(duration % 60):02d}",
                "size_bytes": size,
                "size_mb": round(size / 1024 / 1024, 2),
                "format": fmt.get("format_long_name", "Unknown"),
            }
    except Exception as e:
        logger.warning(f"Could not get video info: {e}")

    return {}

# ── Endpoints ─────────────────────────────────────────────────────────────────

@app.get("/health")
def health():
    return {
        "status":  "ok",
        "service": "Video to Audio Converter",
        "version": "1.0.0",
        "ffmpeg":  FFMPEG_BIN,
        "ffmpeg_bundled": True,
        "system_ffmpeg_required": False,
        "supported_input":  sorted(ALLOWED_INPUT),
        "supported_output": sorted(ALLOWED_OUTPUT),
    }


@app.post("/convert")
async def convert(
    video:   UploadFile = File(...),
    format:  str        = Form("mp3"),
    quality: str        = Form("medium"),
):
    """
    Convert an uploaded video file to audio.
    Returns the audio file as a download.
    """
    # Validate input extension
    original_name = video.filename or "video"
    ext = Path(original_name).suffix.lstrip(".").lower()

    if ext not in ALLOWED_INPUT:
        raise HTTPException(
            status_code=422,
            detail=f"Unsupported input format '{ext}'. Allowed: {', '.join(sorted(ALLOWED_INPUT))}",
        )

    if format.lower() not in ALLOWED_OUTPUT:
        raise HTTPException(
            status_code=422,
            detail=f"Unsupported output format '{format}'. Allowed: {', '.join(sorted(ALLOWED_OUTPUT))}",
        )

    # Save uploaded file to temp
    tmp_input = str(TEMP_DIR / f"{uuid.uuid4().hex}.{ext}")
    try:
        with open(tmp_input, "wb") as f:
            shutil.copyfileobj(video.file, f)

        # Convert
        output_path = convert_video_to_audio(tmp_input, format, quality)

        # Build download filename
        base_name     = Path(original_name).stem
        download_name = f"{base_name}.{format}"

        return FileResponse(
            path=output_path,
            media_type=MIME_TYPES.get(format, "application/octet-stream"),
            filename=download_name,
            background=None,   # file deleted after send via cleanup below
        )

    except ValueError as e:
        raise HTTPException(status_code=422, detail=str(e))
    except RuntimeError as e:
        raise HTTPException(status_code=500, detail=str(e))
    except Exception as e:
        logger.error(f"Unexpected error: {e}")
        raise HTTPException(status_code=500, detail="Conversion failed unexpectedly")
    finally:
        # Clean up input temp file
        try:
            if Path(tmp_input).exists():
                os.unlink(tmp_input)
        except Exception:
            pass


@app.post("/info")
async def video_info(video: UploadFile = File(...)):
    """Get metadata about a video file without converting it."""
    original_name = video.filename or "video"
    ext = Path(original_name).suffix.lstrip(".").lower()

    if ext not in ALLOWED_INPUT:
        raise HTTPException(status_code=422, detail=f"Unsupported format: {ext}")

    tmp_input = str(TEMP_DIR / f"{uuid.uuid4().hex}.{ext}")
    try:
        with open(tmp_input, "wb") as f:
            shutil.copyfileobj(video.file, f)
        return get_video_info(tmp_input)
    finally:
        try:
            if Path(tmp_input).exists():
                os.unlink(tmp_input)
        except Exception:
            pass


@app.delete("/cleanup")
def cleanup_temp():
    """Remove old temp files (call periodically)."""
    import time
    deleted = 0
    for f in TEMP_DIR.iterdir():
        if f.is_file() and (time.time() - f.stat().st_mtime) > 3600:
            try:
                f.unlink()
                deleted += 1
            except Exception:
                pass
    return {"deleted": deleted}


if __name__ == "__main__":
    import uvicorn
    port = int(os.environ.get("PORT", 8008))
    logger.info(f"Starting Video Converter on port {port}")
    logger.info(f"FFmpeg: {FFMPEG_BIN}")
    uvicorn.run("video_converter:app", host="0.0.0.0", port=port, reload=False)
