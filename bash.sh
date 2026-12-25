#!/bin/bash

# Git Upload Automation Script

echo "     WordWise Git Upload"

# Check if there are changes
if [ -z "$(git status --porcelain)" ]; then
    echo "No changes to upload."
    exit 0
fi

# Ask for commit message
read -p "Enter your commit message: " message

# Validate commit message
if [ -z "$message" ]; then
    echo "Error: Commit message cannot be empty."
    exit 1
fi

# Add changes
git add .

# Commit changes
git commit -m "$message"

# Push changes
branch=$(git branch --show-current)

git push origin "$branch"

echo "Upload process completed!"
