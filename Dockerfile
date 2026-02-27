# Liftz - optional custom WordPress image (docker-compose uses official image + volume mount)
# Use Dockerfile.prod for building the theme image for k8s/Helm
FROM wordpress:apache
EXPOSE 80
