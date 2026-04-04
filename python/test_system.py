#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Comprehensive system test to identify issues."""

import sys
import json
import re
from main_optimized import (
    paraphrase_text, humanize_text, rearrange_statements,
    check_similarity, summarize_text, get_synonyms, replace_synonyms
)

def test_synonyms():
    """Test synonym retrieval."""
    print("\n=== TESTING SYNONYMS ===")
    test_words = ["good", "bad", "important", "help", "make"]
    for word in test_words:
        syns = get_synonyms(word)
        print(f"[OK] {word}: {len(syns)} synonyms - {syns[:3]}")
    return True

def test_replace_synonyms():
    """Test word replacement."""
    print("\n=== TESTING WORD REPLACEMENT ===")
    text = "The good system is very important and helps make things better."
    print(f"Original: {text}")
    
    for rate in [0.5, 0.75, 0.9]:
        result = replace_synonyms(text, rate)
        print(f"Rate {rate}: {result}")
    return True

def test_paraphrase():
    """Test paraphrase function."""
    print("\n=== TESTING PARAPHRASE ===")
    text = "The system is very good and important. It helps make things better."
    print(f"Original: {text}")
    
    for intensity in ["light", "moderate", "aggressive"]:
        result = paraphrase_text(text, intensity=intensity)
        print(f"  {intensity}: {result}")
    return True

def test_humanize():
    """Test humanize function."""
    print("\n=== TESTING HUMANIZE ===")
    text = "The system is very good and important. It helps make things better."
    print(f"Original: {text}")
    
    for intensity in ["light", "moderate", "aggressive"]:
        result = humanize_text(text, intensity=intensity)
        print(f"  {intensity}: {result}")
    return True

def test_rearrange():
    """Test rearrangement function."""
    print("\n=== TESTING REARRANGEMENT ===")
    text = "First statement here. Second statement here. Third statement here."
    print(f"Original: {text}")
    
    for mode in ["random", "reverse", "keyword", "length"]:
        result = rearrange_statements(text, mode)
        print(f"  {mode}: {result}")
    return True

def test_similarity():
    """Test similarity checking."""
    print("\n=== TESTING SIMILARITY ===")
    text1 = "The system is good and important."
    text2 = "The system is excellent and crucial."
    text3 = "Completely different text about something else."
    
    score1 = check_similarity(text1, text2)
    score2 = check_similarity(text1, text3)
    
    print(f"  Similar texts: {score1:.2%}")
    print(f"  Different texts: {score2:.2%}")
    return True

def test_summarize():
    """Test summarization."""
    print("\n=== TESTING SUMMARIZATION ===")
    text = "The system works well. It is efficient. Performance is excellent. The design is clean. The code is maintainable."
    print(f"Original: {text}")
    
    result = summarize_text(text, max_length=100)
    print(f"  Summary: {result}")
    return True

def test_edge_cases():
    """Test edge cases."""
    print("\n=== TESTING EDGE CASES ===")
    
    # Empty text
    try:
        result = paraphrase_text("")
        print("[FAIL] Empty text should fail")
        return False
    except:
        print("[OK] Empty text handled")
    
    # Very short text
    try:
        result = paraphrase_text("Hi")
        print("[FAIL] Short text should fail")
        return False
    except:
        print("[OK] Short text handled")
    
    # Single sentence
    text = "This is a single sentence."
    result = rearrange_statements(text)
    print(f"[OK] Single sentence rearrange: {result}")
    
    # Text with no synonyms
    text = "xyz abc def ghi"
    result = paraphrase_text(text)
    print(f"[OK] No synonyms text: {result}")
    
    return True

def test_replacement_rate():
    """Test actual replacement rates."""
    print("\n=== TESTING REPLACEMENT RATES ===")
    text = "The good system is very important and helps make things better and more efficient."
    
    for intensity in ["light", "moderate", "aggressive"]:
        result = paraphrase_text(text, intensity=intensity)
        
        original_words = text.split()
        result_words = result.split()
        
        changes = 0
        for orig, new in zip(original_words, result_words):
            orig_clean = orig.lower().strip('.,!?;:')
            new_clean = new.lower().strip('.,!?;:')
            if orig_clean != new_clean and orig_clean and new_clean:
                changes += 1
        
        rate = (changes / len(original_words)) * 100
        print(f"  {intensity}: {changes}/{len(original_words)} words changed ({rate:.1f}%)")
    
    return True

def main():
    """Run all tests."""
    print("=" * 60)
    print("COMPREHENSIVE SYSTEM TEST")
    print("=" * 60)
    
    tests = [
        ("Synonyms", test_synonyms),
        ("Word Replacement", test_replace_synonyms),
        ("Paraphrase", test_paraphrase),
        ("Humanize", test_humanize),
        ("Rearrangement", test_rearrange),
        ("Similarity", test_similarity),
        ("Summarization", test_summarize),
        ("Edge Cases", test_edge_cases),
        ("Replacement Rates", test_replacement_rate),
    ]
    
    results = {}
    for name, test_func in tests:
        try:
            results[name] = test_func()
        except Exception as e:
            print(f"[FAIL] {name} FAILED: {e}")
            import traceback
            traceback.print_exc()
            results[name] = False
    
    print("\n" + "=" * 60)
    print("TEST SUMMARY")
    print("=" * 60)
    for name, passed in results.items():
        status = "[PASS]" if passed else "[FAIL]"
        print(f"{status} {name}")
    
    total = len(results)
    passed = sum(1 for v in results.values() if v)
    print(f"\nTotal: {passed}/{total} tests passed")
    
    return all(results.values())

if __name__ == "__main__":
    success = main()
    sys.exit(0 if success else 1)
