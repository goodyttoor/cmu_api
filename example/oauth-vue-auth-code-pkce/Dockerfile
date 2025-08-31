FROM node:20 AS builder
COPY ./app/ /app
WORKDIR /app
RUN npm install && npm run build

FROM nginx:alpine
COPY ./ngx.conf /etc/nginx/conf.d/
COPY --from=builder /app/dist/ /usr/share/nginx/html/app/
