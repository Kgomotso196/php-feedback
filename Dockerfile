# Use official PHP Apache image
FROM php:8.2-apache

# Copy your PHP files into the container
COPY . /var/www/html/

# Expose port 80
EXPOSE 80

# Ensure Apache serves files correctly
RUN chmod -R 755 /var/www/html

# Start Apache in foreground
CMD ["apache2-foreground"]
