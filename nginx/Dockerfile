FROM node:20-alpine AS react-builder

# Build React app
WORKDIR /app
COPY react/package*.json ./
RUN npm install
COPY react/ ./
RUN npm run build

# Nginx stage
FROM nginx:alpine

# Copy React build to nginx
COPY --from=react-builder /app/dist /usr/share/nginx/html

# Copy nginx configuration
COPY nginx/nginx.conf /etc/nginx/nginx.conf

# Expose port 80
EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]
