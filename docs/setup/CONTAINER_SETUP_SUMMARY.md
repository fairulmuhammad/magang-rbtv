# Container Setup Summary

## 🎯 Konsep: Dual Container Strategy

Setup ini akan membuat **container BARU** untuk testing tanpa menghapus container lama.

```
┌─────────────────────────────────────────────────────────────────┐
│                    LAPTOP LOCAL ENVIRONMENT                      │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  📦 OLD CONTAINERS (Preserved)          📦 NEW CONTAINERS       │
│  ├─ magang-app           :8086          ├─ magang-server-app    │
│  └─ magang-db            :3307          ├─ magang-server-db     │
│                                         └─ magang-server-redis   │
│  Purpose: Backup/Reference              Purpose: Server Testing  │
│  Status:  Stopped (can restart)         Status:  Active          │
│  URL:     http://localhost:8086         URL:     http://localhost:8087│
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
```

## 📊 Container Specifications

### Old Containers (Preserved)
```yaml
magang-app:
  - Port: 8086
  - Status: Stopped (preserved as backup)
  - Purpose: Reference untuk progress kerja sebelumnya
  
magang-db:
  - Port: 3307
  - Status: Stopped
  - Data: Progress kerja lama
```

### New Containers (Server Branch)
```yaml
magang-server-app:
  - Port: 8087 (external) → 8080 (internal)
  - Image: Built from Dockerfile
  - Purpose: Testing performance dari server branch
  
magang-server-db:
  - Port: 3308 (external) → 3306 (internal)
  - Image: mysql:8.0
  - Data: Imported from server_latest_export.sql (40MB)
  - Features: Auto-import on first run
  
magang-server-redis:
  - Port: 6380 (external) → 6379 (internal)
  - Image: redis:7-alpine
  - Purpose: Cache & session storage
```

## 🔌 Port Mapping

| Service | Old Port | New Port | Purpose |
|---------|----------|----------|---------|
| App     | 8086     | **8087** | Web application |
| MySQL   | 3307     | **3308** | Database (external access) |
| Redis   | -        | **6380** | Cache server |

## 🌐 URLs

| Environment | URL | Status |
|-------------|-----|--------|
| **Old Container** | http://localhost:8086 | Preserved (stopped) |
| **Server Branch** | http://localhost:**8087** | Active (new) |
| **Telescope (New)** | http://localhost:8087/telescope | Active |
| **Admin (New)** | http://localhost:8087/admin | Active |

## 🔄 How to Switch Between Environments

### Start New Environment (Server Branch)
```bash
./setup-laptop.sh
# or
docker-compose up -d
```

### Access Old Environment
```bash
# Start old containers
docker start magang-app magang-db

# Access old app
open http://localhost:8086

# Stop when done
docker stop magang-app magang-db
```

### Run Both Simultaneously
```bash
# Both can run at the same time!
docker start magang-app magang-db         # Old: port 8086
docker-compose up -d                       # New: port 8087

# Compare performance side-by-side
# Old: http://localhost:8086
# New: http://localhost:8087
```

## 📝 Network Configuration

### Old Setup
```yaml
Network: magang_default (external)
- Used shared network with other services
```

### New Setup  
```yaml
Network: magang-server-network (internal bridge)
- Isolated network for clean testing
- All services communicate internally
- External access via port mapping
```

## 🗄️ Database Configuration

### Old Database
- Container: `magang-db`
- Port: 3307
- Data: Progress kerja sebelumnya
- Status: **Preserved** (tidak akan dihapus)

### New Database
- Container: `magang-server-db`
- Port: 3308
- Data: **Auto-imported** from `database/import/server_latest_export.sql`
- Size: 40MB
- Export Date: December 15, 2025
- Content: Latest articles, categories, tags, ads dari server

## 🚀 Quick Commands

```bash
# Setup new environment
./setup-laptop.sh

# View status of all containers
docker ps -a | grep magang

# View logs
docker-compose logs -f                    # New containers
docker logs magang-app                    # Old container

# Access containers
docker exec -it magang-server-app bash    # New
docker exec -it magang-app bash           # Old

# Access databases
docker exec -it magang-server-db mysql -uroot -psecret magang_news_new   # New
docker exec -it magang-db mysql -uroot -psecret magang_news_new          # Old

# Stop containers
docker-compose down                       # New (server branch)
docker stop magang-app magang-db          # Old
```

## ✅ Safety Features

1. ✅ **No Cleanup**: Script tidak menghapus container lama
2. ✅ **Different Names**: Semua container baru punya nama berbeda
3. ✅ **Different Ports**: Tidak ada konflik port
4. ✅ **Separate Networks**: Network terpisah untuk isolasi
5. ✅ **Separate Volumes**: Data tidak akan overwrite

## 🎯 Testing Workflow

```
1. Setup server branch
   └─> ./setup-laptop.sh

2. Test new environment (port 8087)
   ├─> Homepage performance
   ├─> Category page load time
   ├─> Article page queries
   └─> Cache hit rates

3. Start old container (optional)
   └─> docker start magang-app magang-db

4. Compare both environments
   ├─> Side-by-side browser tabs
   ├─> DevTools metrics comparison
   └─> Telescope query analysis

5. Document findings
   └─> Screenshot, metrics, conclusions
```

## 🔍 Verification Commands

```bash
# Check all magang containers
docker ps -a --format "table {{.Names}}\t{{.Status}}\t{{.Ports}}" | grep magang

# Check networks
docker network ls | grep magang

# Check volumes
docker volume ls | grep magang

# Verify port availability
sudo lsof -i :8086   # Old app
sudo lsof -i :8087   # New app
sudo lsof -i :3307   # Old DB
sudo lsof -i :3308   # New DB
```

---

**Ready to proceed?** Run `./setup-laptop.sh` to start! 🚀
