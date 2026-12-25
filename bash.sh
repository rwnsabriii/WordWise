#!/bin/bash


echo "     WordWise Git Upload"


if [ -z "$(git status --porcelain)" ]; then
    echo "No changes to upload."
    exit 0
fi

read -p "Enter your commit message: " message


if [ -z "$message" ]; then
    echo "Error: Commit message cannot be empty."
    exit 1
fi


git add .


git commit -m "$message"

branch=$(git branch --show-current)

git push origin "$branch"

echo "Upload process completed!"
