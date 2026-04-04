# Vocabulary Training System

## Overview
This system allows you to continuously expand the synonym vocabulary used by the paraphrasing engine.

## Files
- `vocabulary_trainer.py` - Interactive CLI tool for managing vocabulary
- `custom_vocabulary.json` - Your custom vocabulary database (auto-created)
- `vocabulary_examples.txt` - Example vocabulary file format

## How to Use

### Method 1: Interactive CLI
```bash
cd c:\xampp\htdocs\integrity\python
python vocabulary_trainer.py
```

Then follow the menu:
1. **Add word** - Add a new word with synonyms
2. **Remove word/synonym** - Remove entries
3. **List vocabulary** - View all words
4. **Search vocabulary** - Find specific words
5. **Import from file** - Bulk import from text file
6. **Export to file** - Export your vocabulary
7. **Generate merge code** - Get Python code to add to main.py

### Method 2: Import from Text File
Create a text file with this format:
```
# Comments start with #
word: synonym1, synonym2, synonym3
lived: resided, dwelled, inhabited
named: called, designated
```

Then import:
```bash
python vocabulary_trainer.py
# Choose option 5 and enter file path
```

### Method 3: Direct Python API
```python
from vocabulary_trainer import add_synonym, list_vocabulary

# Add a word
add_synonym("walked", ["strolled", "moved", "proceeded"])

# Add multiple words
words = {
    "talked": ["spoke", "conversed", "discussed"],
    "looked": ["gazed", "observed", "viewed"]
}
for word, synonyms in words.items():
    add_synonym(word, synonyms)

# List all
list_vocabulary()
```

## Auto-Loading
The system automatically loads `custom_vocabulary.json` when the Python service starts. Any words you add will be immediately available for paraphrasing.

## Best Practices

### 1. Match Verb Tenses
❌ Bad: `lived: live, dwell, reside`
✅ Good: `lived: resided, dwelled, inhabited`

### 2. Match Part of Speech
❌ Bad: `teacher: teach, educate, instruct` (mixing noun with verbs)
✅ Good: `teacher: instructor, educator, tutor` (all nouns)

### 3. Keep Synonyms Contextually Similar
❌ Bad: `small: tiny, little, young, short` (mixing size with age)
✅ Good: `small: tiny, little, modest` (all about size)

### 4. Avoid Archaic Words
❌ Bad: `girl: maiden, damsel, lass`
✅ Good: `girl: young woman, lady, female`

## Training Workflow

1. **Test your text** - Run paraphrasing and identify grammar errors
2. **Find problematic words** - Note words that get replaced incorrectly
3. **Add proper synonyms** - Use vocabulary_trainer.py to add correct alternatives
4. **Restart service** - The new vocabulary loads automatically
5. **Test again** - Verify improvements

## Example Training Session

```bash
# Start trainer
python vocabulary_trainer.py

# Add past tense verbs
> 1
Enter word: walked
Enter synonyms: strolled, moved, proceeded
✓ Added 'walked' with 3 synonyms

> 1
Enter word: talked
Enter synonyms: spoke, conversed, discussed
✓ Added 'talked' with 3 synonyms

# Export for backup
> 6
Enter file path: my_vocabulary_backup.txt
✓ Exported 2 words to my_vocabulary_backup.txt

# Restart Python service to load new vocabulary
```

## Bulk Import Example

Create `my_words.txt`:
```
# My custom vocabulary
walked: strolled, moved, proceeded
talked: spoke, conversed, discussed
smiled: grinned, beamed
laughed: chuckled, giggled
cried: wept, sobbed
```

Import:
```bash
python vocabulary_trainer.py
> 5
Enter file path: my_words.txt
✓ Imported 5 words from my_words.txt
```

## Tips

- Start with common verbs in past tense (they cause most grammar errors)
- Add 2-3 synonyms per word (more isn't always better)
- Test after every 10-20 words added
- Keep a backup of your vocabulary file
- Share vocabulary files with your team

## Troubleshooting

**Q: Changes not appearing?**
A: Restart the Python service: `taskkill /F /IM python.exe && cd python && python main.py`

**Q: How to reset vocabulary?**
A: Delete `custom_vocabulary.json` and restart

**Q: Can I edit the JSON directly?**
A: Yes, but use the trainer tool to avoid syntax errors

**Q: How many words can I add?**
A: Unlimited, but keep it focused on quality over quantity
