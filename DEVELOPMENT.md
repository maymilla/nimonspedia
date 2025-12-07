# Nimonspedia Development Guide

## Table of Contents
1. [Quick Start](#quick-start)
2. [Project Architecture](#project-architecture)
3. [Development Workflow](#development-workflow)
4. [Working with Services](#working-with-services)
5. [Database Management](#database-management)
6. [Testing](#testing)
7. [Common Development Tasks](#common-development-tasks)
8. [Debugging Tips](#debugging-tips)

---

## Quick Start

### First Time Setup
```bash
# 1. Clone the repository
git clone <repository-url>
cd milestone-1-tugas-besar-if-3110-web-based-development-k02-10

# 2. Copy environment file
cp .env.example .env

# 3. Generate VAPID keys for push notifications
npx web-push generate-vapid-keys
# Copy the output to .env (VAPID_PUBLIC_KEY and VAPID_PRIVATE_KEY)

# 4. Install dependencies (optional, for local development)
cd node && npm install && cd ..
cd react && npm install && cd ..

# 5. Start all services
docker compose up -d --build

# 6. Wait for services to be healthy (~30-60 seconds)
docker compose ps

# 7. Access the application
# Main app: http://localhost:8080
# React pages: http://localhost:8080/auction, /chat, /admin/login
```

### Daily Development Workflow
```bash
# Start services
docker compose up -d

# View logs (all services)
docker compose logs -f

# View logs (specific service)
docker compose logs -f php
docker compose logs -f node

# Stop services
docker compose down
```

---

## Project Architecture

### Services Overview
```
┌─────────────────────────────────────────────┐
│          Client (Browser)                    │
│  - PHP Pages (M1 - /login, /products, etc) │
│  - React Pages (M2 - /auction, /chat, etc) │
└──────────────────┬──────────────────────────┘
                   │
                   ↓
┌─────────────────────────────────────────────┐
│          Nginx (Port 8080)                   │
│  - Reverse Proxy                             │
│  - Serves React Static Files                 │
│  - Routes requests to PHP/Node               │
└────┬────────────────────────────────────┬───┘
     │                                    │
     ↓                                    ↓
┌─────────────┐                    ┌─────────────┐
│ PHP-FPM     │                    │ Node.js     │
│ Port 9000   │                    │ Port 3001   │
│             │                    │             │
│ - M1 Pages  │                    │ - WebSocket │
│ - REST API  │                    │ - Admin API │
│ - Session   │                    │ - Push API  │
└──────┬──────┘                    └──────┬──────┘
       │                                  │
       └──────────────┬───────────────────┘
                      ↓
        ┌─────────────────────────┐
        │  PostgreSQL + Redis     │
        │  - Port 5432 (Postgres) │
        │  - Port 6379 (Redis)    │
        └─────────────────────────┘
```

### Directory Structure
```
/
├── nginx/                   # Nginx reverse proxy
│   ├── Dockerfile          # Multi-stage: React build + Nginx
│   └── nginx.conf          # Routing configuration
│
├── php/                     # PHP backend (Milestone 1)
│   ├── Dockerfile          # PHP-FPM + extensions
│   ├── php.ini             # PHP configuration
│   ├── db/                 # Database schema & seeders
│   │   ├── schema.sql
│   │   └── seeder.sql
│   └── src/                # PHP application code
│       ├── index.php       # Entry point
│       ├── config/         # Database, routes, autoload
│       ├── app/
│       │   ├── controllers/
│       │   ├── models/
│       │   ├── views/
│       │   └── utils/
│       └── public/         # Static assets & uploads
│
├── node/                    # Node.js backend (Milestone 2)
│   ├── Dockerfile
│   ├── package.json
│   └── src/
│       ├── index.js        # Express + WebSocket server
│       ├── config/         # Database & Redis config
│       ├── routes/         # API routes
│       ├── controllers/    # Business logic
│       ├── middleware/     # Auth, validation
│       └── services/       # WebSocket, Push, etc
│
├── react/                   # React SPA (Milestone 2)
│   ├── Dockerfile          # (Used by nginx build)
│   ├── package.json
│   ├── vite.config.ts
│   └── src/
│       ├── App.tsx         # Main router
│       ├── pages/          # Page components
│       ├── components/     # Reusable components
│       ├── hooks/          # Custom hooks
│       ├── services/       # API & WebSocket clients
│       └── utils/          # Helper functions
│
├── docker-compose.yml       # Orchestrates all services
└── .env                     # Environment variables
```

---

## Development Workflow

### Hot Reload Development

#### PHP Development
PHP uses volume mounts, so changes are reflected immediately:
```bash
# Edit files in php/src/
# Refresh browser - changes are live!

# If you modify routes or core files, no restart needed
# But if you change php.ini, restart PHP:
docker compose restart php
```

#### React Development (Two Options)

**Option 1: Local Development Server (Recommended for active React development)**
```bash
cd react
npm run dev
# Access at http://localhost:5173
# Hot reload works automatically
# API calls proxy to http://localhost:8080 via Vite config
```

**Option 2: Docker Build (For testing production build)**
```bash
# Rebuild nginx (which includes React build)
docker compose up -d --build nginx
# Access at http://localhost:8080
```

#### Node.js Development (Two Options)

**Option 1: Local Development (Recommended for active Node development)**
```bash
cd node
npm run dev
# Nodemon watches for changes and auto-restarts
```

**Option 2: Docker with Volume Mount**
```bash
# Already configured in docker-compose.yml
# Edit files in node/src/
# Restart to see changes:
docker compose restart node
```

### Working with Git
```bash
# Create feature branch
git checkout -b feature/auction-bidding

# Make changes and commit frequently
git add .
git commit -m "feat: add auction bidding logic"

# Push to remote
git push origin feature/auction-bidding

# Create pull request on GitHub
```

---

## Working with Services

### PHP Service

#### Access PHP Container
```bash
docker compose exec php sh
```

#### Run PHP Commands
```bash
# Check PHP version
docker compose exec php php -v

# Test database connection
docker compose exec php php -r "
try {
    \$pdo = new PDO('pgsql:host=db;port=5432;dbname=nimonspedia', 'nimonspedia_user', 'nimonspedia_pass');
    echo 'Connected successfully!';
} catch (Exception \$e) {
    echo 'Error: ' . \$e->getMessage();
}
"

# Check loaded extensions
docker compose exec php php -m | grep -i redis
docker compose exec php php -m | grep -i pdo
```

#### Add New PHP Controller
```bash
# 1. Create controller in php/src/app/controllers/
# Example: AuctionController.php

# 2. Register route in php/src/config/routes.php
$router->add('GET', '/auction', 'AuctionController', 'index');

# 3. No restart needed - refresh browser!
```

### Node.js Service

#### Access Node Container
```bash
docker compose exec node sh
```

#### Add New Node.js Route
```bash
# 1. Create route file in node/src/routes/
# Example: auction.js

# 2. Import in node/src/index.js
import auctionRoutes from './routes/auction.js';
app.use('/auction', auctionRoutes);

# 3. Restart Node service
docker compose restart node
```

#### Test WebSocket Connection
```javascript
// In browser console:
const socket = io('http://localhost:8080/ws', { 
  path: '/ws/socket.io',
  withCredentials: true 
});

socket.on('connect', () => {
  console.log('✅ Connected:', socket.id);
});

socket.on('connect_error', (error) => {
  console.error('❌ Connection error:', error);
});

// Emit events
socket.emit('chat:message', { room: 'store:1', message: 'Hello!' });
```

### React Service

#### Add New React Page
```bash
# 1. Create page component in react/src/pages/
# Example: AuctionDetailPage.tsx

# 2. Add route in react/src/App.tsx
<Route path="/auction/:id" element={<AuctionDetailPage />} />

# 3. If developing locally:
cd react && npm run dev

# 4. If using Docker, rebuild:
docker compose up -d --build nginx
```

#### Install New React Package
```bash
cd react
npm install package-name
npm install -D @types/package-name  # For TypeScript types

# Update package-lock.json
git add package.json package-lock.json
```

---

## Database Management

### Access Database
```bash
# Using psql
docker compose exec db psql -U nimonspedia_user -d nimonspedia

# Common psql commands:
\dt          # List tables
\d users     # Describe users table
\q           # Quit
```

### Run SQL Queries
```bash
# Direct query
docker compose exec db psql -U nimonspedia_user -d nimonspedia -c "SELECT * FROM users LIMIT 5;"

# From SQL file
docker compose exec -T db psql -U nimonspedia_user -d nimonspedia < my_query.sql
```

### Database Migrations

#### Add New Table
```bash
# 1. Edit php/db/schema.sql
# 2. Recreate database:
docker compose down -v
docker compose up -d

# OR migrate manually:
docker compose exec db psql -U nimonspedia_user -d nimonspedia -c "
CREATE TABLE auctions (
    auction_id SERIAL PRIMARY KEY,
    product_id INT REFERENCES products(product_id),
    starting_price INT NOT NULL,
    created_at TIMESTAMP DEFAULT NOW()
);
"
```

#### Seed Test Data
```bash
# Add to php/db/seeder.sql or create new file
docker compose exec -T db psql -U nimonspedia_user -d nimonspedia < php/db/seeder.sql
```

### Database Backup & Restore
```bash
# Backup
docker compose exec db pg_dump -U nimonspedia_user nimonspedia > backup.sql

# Restore
docker compose exec -T db psql -U nimonspedia_user -d nimonspedia < backup.sql
```

---

## Testing

### Manual Testing URLs

**PHP Pages (Milestone 1):**
- http://localhost:8080/login
- http://localhost:8080/register
- http://localhost:8080/products
- http://localhost:8080/products/1
- http://localhost:8080/shoppingcart

**React Pages (Milestone 2):**
- http://localhost:8080/auction
- http://localhost:8080/auction/1
- http://localhost:8080/chat
- http://localhost:8080/admin/login

**API Endpoints:**
```bash
# PHP API
curl http://localhost:8080/api/php/products

# Node API
curl http://localhost:8080/api/node/health
curl http://localhost:8080/api/node/admin/users \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

### WebSocket Testing
```javascript
// Browser console
const socket = io('http://localhost:8080/ws', { path: '/ws/socket.io' });

// Test auction bidding
socket.emit('auction:join', { auctionId: 1 });
socket.on('auction:bid', (data) => console.log('New bid:', data));

// Test chat
socket.emit('chat:message', { storeId: 1, message: 'Test' });
socket.on('chat:message', (data) => console.log('New message:', data));
```

---

## Common Development Tasks

### Add New Feature (Example: Auction Bidding)

**1. Database Schema**
```sql
-- Edit php/db/schema.sql
CREATE TABLE auction_bids (
    bid_id SERIAL PRIMARY KEY,
    auction_id INT REFERENCES auctions(auction_id),
    bidder_id INT REFERENCES users(user_id),
    bid_amount INT NOT NULL,
    bid_time TIMESTAMP DEFAULT NOW()
);
```

**2. Node.js Backend (WebSocket)**
```javascript
// node/src/services/websocket.js
socket.on('auction:bid', async (data) => {
    const { auctionId, bidAmount } = data;
    
    // Validate and save bid to database
    await saveBid(socket.userId, auctionId, bidAmount);
    
    // Broadcast to all users in auction room
    io.to(`auction:${auctionId}`).emit('auction:bid', {
        auctionId,
        bidAmount,
        bidderId: socket.userId,
        timestamp: new Date()
    });
});
```

**3. React Frontend**
```tsx
// react/src/pages/AuctionDetailPage.tsx
import { useWebSocket } from '../hooks/useWebSocket';

function AuctionDetailPage() {
    const { socket } = useWebSocket();
    
    const placeBid = (amount: number) => {
        socket().emit('auction:bid', { 
            auctionId: 1, 
            bidAmount: amount 
        });
    };
    
    useEffect(() => {
        socket().on('auction:bid', (data) => {
            console.log('New bid received:', data);
            // Update UI
        });
        
        return () => socket().off('auction:bid');
    }, []);
}
```

**4. Test the Feature**
```bash
# Restart services
docker compose restart node

# Test in browser
# Open http://localhost:8080/auction/1 in two tabs
# Place a bid in one tab, see it appear in the other
```

### Add New API Endpoint

**PHP API (for session-based features):**
```php
// php/src/app/controllers/OrderController.php
public function create() {
    // Logic here
    $this->json(['success' => true]);
}

// php/src/config/routes.php
$router->add('POST', '/api/php/orders', 'OrderController', 'create');
```

**Node.js API (for admin/JWT features):**
```javascript
// node/src/routes/admin.js
router.get('/stats', verifyJWT, async (req, res) => {
    const stats = await getStatistics();
    res.json(stats);
});
```

---

## Debugging Tips

### Check Service Status
```bash
docker compose ps
# All should show "Up" and "healthy"
```

### View Logs
```bash
# All services
docker compose logs -f

# Specific service
docker compose logs -f nginx
docker compose logs -f php
docker compose logs -f node

# Last 50 lines
docker compose logs --tail=50 php

# Follow logs from specific time
docker compose logs --since 2m php
```

### Debug Database Connection
```bash
# From PHP
docker compose exec php php -r "
\$pdo = new PDO('pgsql:host=db;dbname=nimonspedia', 'nimonspedia_user', 'nimonspedia_pass');
echo 'Connected: ' . \$pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
"

# From Node
docker compose exec node sh
node -e "
const { Pool } = require('pg');
const pool = new Pool({host:'db', database:'nimonspedia', user:'nimonspedia_user', password:'nimonspedia_pass'});
pool.query('SELECT NOW()').then(r => console.log(r.rows[0]));
"
```

### Debug Redis Connection
```bash
# Test Redis
docker compose exec redis redis-cli ping
# Should return: PONG

# Check session data
docker compose exec redis redis-cli
> KEYS *
> GET PHPREDIS_SESSION:your_session_id
```

### Common Issues

**Port Conflicts:**
```bash
# Check what's using port 8080
netstat -ano | findstr :8080

# Change port in docker-compose.yml
nginx:
  ports:
    - "8081:80"
```

**Database Not Ready:**
```bash
# Check health
docker compose ps db

# If unhealthy, check logs
docker compose logs db

# Recreate database
docker compose down -v
docker compose up -d
```

**React Build Errors:**
```bash
# Build locally to see detailed errors
cd react
npm run build

# Fix errors, then rebuild
docker compose up -d --build nginx
```

---

## Best Practices

### Code Organization
- Keep controllers thin, move business logic to models/services
- Use meaningful variable names
- Comment complex logic
- Follow PSR-12 for PHP, Airbnb for JavaScript/TypeScript

### Git Workflow
```bash
# Always create feature branches
git checkout -b feature/your-feature

# Commit often with meaningful messages
git commit -m "feat: add auction countdown timer"
git commit -m "fix: resolve WebSocket reconnection issue"

# Pull before pushing
git pull origin main
git push origin feature/your-feature
```

### Environment Variables
- Never commit `.env` file
- Always update `.env.example` when adding new variables
- Use descriptive variable names

### Security
- Always sanitize user input
- Use prepared statements for SQL queries
- Validate data on both client and server
- Keep dependencies updated

---

Happy coding! 🚀
