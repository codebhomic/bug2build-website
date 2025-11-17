# Docker Compose Command Reference

## 🟢 Start & Stop

```bash
# Start with logs
docker-compose up

# Start in background
docker-compose up -d

# Stop services
docker-compose down

# Stop and delete data
docker-compose down -v
```

---

## 📊 Monitoring

```bash
# Check status
docker ps
docker-compose ps

# View logs
docker-compose logs
docker-compose logs -f
docker-compose logs web
docker-compose logs db
```

---

## 🧰 Maintenance

```bash
# Restart services
docker-compose restart

# Rebuild after changes
docker-compose up -d --build

# Access containers
docker exec -it connect_form-web-1 bash
docker exec -it connect_form-db-1 mysql -u admin -ppassword bug2build
```

---

## ⚙️ Troubleshooting

```bash
# Check port usage
netstat -tulpn | grep :8080

# Cleanup system
docker system prune

# Reset everything
docker-compose down -v
docker-compose up -d --build
```
