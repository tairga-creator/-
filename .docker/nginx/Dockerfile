FROM nginx:alpine

# Set working directory
WORKDIR /var/www

# Copy nginx configuration
COPY .docker/nginx/default.conf /etc/nginx/conf.d/default.conf

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]
