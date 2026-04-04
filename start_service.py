#!/usr/bin/env python
"""
IntegrityScan Python AI Service Launcher
Automatically installs dependencies and starts the FastAPI service
"""

import subprocess
import sys
import os
from pathlib import Path

def main():
    print("=" * 60)
    print("IntegrityScan Python AI Service Launcher")
    print("=" * 60)
    print()
    
    # Get the python directory
    python_dir = Path(__file__).parent / "python"
    os.chdir(python_dir)
    
    print(f"Working directory: {python_dir}")
    print()
    
    # Check Python version
    print("Checking Python version...")
    version = sys.version_info
    if version.major < 3 or (version.major == 3 and version.minor < 8):
        print(f"❌ Python 3.8+ required, but found {version.major}.{version.minor}")
        sys.exit(1)
    print(f"✓ Python {version.major}.{version.minor}.{version.micro}")
    print()
    
    # Install dependencies
    print("Installing dependencies...")
    print("(This may take 5-10 minutes on first run)")
    print()
    
    # Try full requirements first
    try:
        subprocess.check_call([
            sys.executable, "-m", "pip", "install", 
            "-r", "requirements.txt", 
            "--quiet"
        ])
        print("✓ Dependencies installed successfully")
    except subprocess.CalledProcessError:
        print("⚠ Full requirements failed, trying minimal requirements...")
        print()
        try:
            subprocess.check_call([
                sys.executable, "-m", "pip", "install", 
                "-r", "requirements-minimal.txt", 
                "--quiet"
            ])
            print("✓ Minimal dependencies installed successfully")
        except subprocess.CalledProcessError as e:
            print(f"❌ Failed to install dependencies: {e}")
            print()
            print("Try running manually:")
            print(f"  {sys.executable} -m pip install --upgrade pip")
            print(f"  {sys.executable} -m pip install fastapi uvicorn torch transformers")
            sys.exit(1)
    
    print()
    print("=" * 60)
    print("Starting FastAPI Service...")
    print("=" * 60)
    print()
    print("Service will be available at: http://localhost:8001")
    print("Health check: http://localhost:8001/health")
    print()
    print("Press Ctrl+C to stop the service")
    print()
    
    # Start the service
    try:
        subprocess.call([
            sys.executable, "-m", "uvicorn",
            "main:app",
            "--host", "0.0.0.0",
            "--port", "8001",
            "--reload"
        ])
    except KeyboardInterrupt:
        print("\n\nService stopped.")
        sys.exit(0)
    except Exception as e:
        print(f"❌ Error starting service: {e}")
        sys.exit(1)

if __name__ == "__main__":
    main()
