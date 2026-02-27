#!/bin/bash

# Liftz local dev - WordPress + MySQL via docker-compose
# Theme is mounted from current directory into the container

echo "Starting WordPress and MySQL..."
docker compose up -d

echo ""
echo "WordPress is running on http://localhost:8080/"
echo "  - First run: complete the install wizard"
echo "  - Create pages: brogram (Brogram template), brogram-intro ([brogram_intro] shortcode)"
echo ""
echo "Run 'docker compose down' to stop."
