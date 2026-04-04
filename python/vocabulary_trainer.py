"""
Vocabulary Training System for IntegrityScan
Allows continuous expansion of synonym dictionary
"""

import json
import os
from typing import Dict, List

VOCAB_FILE = "custom_vocabulary.json"

def load_custom_vocabulary() -> Dict[str, List[str]]:
    """Load custom vocabulary from JSON file."""
    if os.path.exists(VOCAB_FILE):
        with open(VOCAB_FILE, 'r', encoding='utf-8') as f:
            return json.load(f)
    return {}

def save_custom_vocabulary(vocab: Dict[str, List[str]]):
    """Save custom vocabulary to JSON file."""
    with open(VOCAB_FILE, 'w', encoding='utf-8') as f:
        json.dump(vocab, f, indent=2, ensure_ascii=False)

def add_synonym(word: str, synonyms: List[str]):
    """Add a word and its synonyms to the custom vocabulary."""
    vocab = load_custom_vocabulary()
    word_lower = word.lower().strip()
    
    if word_lower in vocab:
        # Merge with existing synonyms
        existing = set(vocab[word_lower])
        new_synonyms = set(s.lower().strip() for s in synonyms)
        vocab[word_lower] = list(existing | new_synonyms)
        print(f"✓ Updated '{word_lower}' with {len(new_synonyms)} new synonyms")
    else:
        vocab[word_lower] = [s.lower().strip() for s in synonyms]
        print(f"✓ Added '{word_lower}' with {len(synonyms)} synonyms")
    
    save_custom_vocabulary(vocab)
    return vocab

def remove_synonym(word: str, synonym: str = None):
    """Remove a synonym or entire word from vocabulary."""
    vocab = load_custom_vocabulary()
    word_lower = word.lower().strip()
    
    if word_lower not in vocab:
        print(f"✗ Word '{word_lower}' not found in vocabulary")
        return vocab
    
    if synonym:
        synonym_lower = synonym.lower().strip()
        if synonym_lower in vocab[word_lower]:
            vocab[word_lower].remove(synonym_lower)
            print(f"✓ Removed synonym '{synonym_lower}' from '{word_lower}'")
            if not vocab[word_lower]:
                del vocab[word_lower]
                print(f"✓ Removed '{word_lower}' (no synonyms left)")
        else:
            print(f"✗ Synonym '{synonym_lower}' not found for '{word_lower}'")
    else:
        del vocab[word_lower]
        print(f"✓ Removed '{word_lower}' from vocabulary")
    
    save_custom_vocabulary(vocab)
    return vocab

def list_vocabulary(search: str = None):
    """List all words in vocabulary or search for specific word."""
    vocab = load_custom_vocabulary()
    
    if not vocab:
        print("Vocabulary is empty. Add words using add_synonym()")
        return
    
    if search:
        search_lower = search.lower()
        matches = {k: v for k, v in vocab.items() if search_lower in k}
        if matches:
            print(f"\n📚 Found {len(matches)} matches for '{search}':\n")
            for word, synonyms in sorted(matches.items()):
                print(f"  {word}: {', '.join(synonyms)}")
        else:
            print(f"✗ No matches found for '{search}'")
    else:
        print(f"\n📚 Custom Vocabulary ({len(vocab)} words):\n")
        for word, synonyms in sorted(vocab.items()):
            print(f"  {word}: {', '.join(synonyms)}")

def import_from_text(file_path: str):
    """Import vocabulary from text file (format: word: synonym1, synonym2, ...)"""
    vocab = load_custom_vocabulary()
    count = 0
    
    try:
        with open(file_path, 'r', encoding='utf-8') as f:
            for line in f:
                line = line.strip()
                if not line or line.startswith('#'):
                    continue
                
                if ':' in line:
                    word, synonyms_str = line.split(':', 1)
                    word = word.strip().lower()
                    synonyms = [s.strip().lower() for s in synonyms_str.split(',')]
                    
                    if word in vocab:
                        existing = set(vocab[word])
                        vocab[word] = list(existing | set(synonyms))
                    else:
                        vocab[word] = synonyms
                    count += 1
        
        save_custom_vocabulary(vocab)
        print(f"✓ Imported {count} words from {file_path}")
    except Exception as e:
        print(f"✗ Error importing: {e}")

def export_to_text(file_path: str):
    """Export vocabulary to text file."""
    vocab = load_custom_vocabulary()
    
    try:
        with open(file_path, 'w', encoding='utf-8') as f:
            f.write("# Custom Vocabulary for IntegrityScan\n")
            f.write("# Format: word: synonym1, synonym2, synonym3\n\n")
            for word, synonyms in sorted(vocab.items()):
                f.write(f"{word}: {', '.join(synonyms)}\n")
        print(f"✓ Exported {len(vocab)} words to {file_path}")
    except Exception as e:
        print(f"✗ Error exporting: {e}")

def merge_with_main():
    """Generate Python code to merge custom vocabulary with main.py SYNONYMS dict."""
    vocab = load_custom_vocabulary()
    
    if not vocab:
        print("✗ No custom vocabulary to merge")
        return
    
    print("\n# Add this to your SYNONYMS dictionary in main.py:\n")
    for word, synonyms in sorted(vocab.items()):
        synonyms_str = ', '.join(f'"{s}"' for s in synonyms)
        print(f'    "{word}": [{synonyms_str}],')
    print(f"\n✓ Generated code for {len(vocab)} words")

# Interactive CLI
if __name__ == "__main__":
    print("=" * 60)
    print("IntegrityScan Vocabulary Trainer")
    print("=" * 60)
    print("\nCommands:")
    print("  1. Add word")
    print("  2. Remove word/synonym")
    print("  3. List vocabulary")
    print("  4. Search vocabulary")
    print("  5. Import from file")
    print("  6. Export to file")
    print("  7. Generate merge code")
    print("  0. Exit")
    print("=" * 60)
    
    while True:
        choice = input("\nEnter command (0-7): ").strip()
        
        if choice == '0':
            print("Goodbye!")
            break
        elif choice == '1':
            word = input("Enter word: ").strip()
            synonyms_str = input("Enter synonyms (comma-separated): ").strip()
            synonyms = [s.strip() for s in synonyms_str.split(',')]
            add_synonym(word, synonyms)
        elif choice == '2':
            word = input("Enter word: ").strip()
            synonym = input("Enter synonym to remove (or leave blank to remove word): ").strip()
            remove_synonym(word, synonym if synonym else None)
        elif choice == '3':
            list_vocabulary()
        elif choice == '4':
            search = input("Enter search term: ").strip()
            list_vocabulary(search)
        elif choice == '5':
            file_path = input("Enter file path: ").strip()
            import_from_text(file_path)
        elif choice == '6':
            file_path = input("Enter file path: ").strip()
            export_to_text(file_path)
        elif choice == '7':
            merge_with_main()
        else:
            print("Invalid command")
