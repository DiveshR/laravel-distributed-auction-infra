# Distributed & Scalable Laravel Auction Architecture

A production-grade, horizontally scalable architecture for a high-traffic live auction application. Built utilizing **Laravel 13**, **PHP 8.4**, and **FrankenPHP**, this repository demonstrates a containerized infrastructure engineered to handle immense, real-time concurrent user traffic while eliminating single points of failure.

## 📚 Documentation

- 🚀 [Build & Setup Guide](./BUILD_GUIDE.md)

---

## 🎛️ What We Are Doing (The Objective)

In high-frequency systems like an online auction, standard monolithic setups crash under sudden traffic spikes (e.g., the final seconds of an auction item closing).

This project shifts away from a single server bottleneck to a **Distributed Cloud System**. We have decoupled the stateless application logic, the file system, the caching layers, and database reading paths so they can scale independently across an isolated virtual network.

---

## 🏗️ System Architecture & Component Design

The ecosystem is composed of the following orchestrated container layers:

### Architecture Flow

```mermaid
flowchart TD

    USER[User Browser]

    LB[Nginx Load Balancer]

    APP1[Laravel App 1]
    APP2[Laravel App 2]

    REDIS[Redis Cache]

    MYSQL[(MySQL Database)]

    MINIO[(MinIO Storage)]

    USER --> LB

    LB --> APP1
    LB --> APP2

    APP1 --> REDIS
    APP2 --> REDIS

    APP1 --> MYSQL
    APP2 --> MYSQL

    APP1 --> MINIO
    APP2 --> MINIO
```

### 1. Layer 7 Load Balancer (`Nginx`)

- Acts as the single entry point (`http://localhost:8080`).
- Configured as an upstream proxy using a Round-Robin algorithm to dynamically split user requests across multiple web heads.

### 2. Horizontal Application Cluster (`FrankenPHP` + `PHP 8.4` Nodes)

- Two identical application server compute nodes (`auction_app_1` and `auction_app_2`).
- Powered by a high-performance **FrankenPHP** runtime execution engine.
- Completely stateless and suitable for horizontal scaling.

### 3. In-Memory Cache & Session Broker (`Redis`)

- Centralizes session state across application nodes.
- Serves as a high-speed cache layer to reduce database load and latency.

### 4. CQRS Read/Write Split Database Layer (`MySQL 8.0`)

- Separates read and write operations.
- Write operations target the primary database.
- Read operations can be routed to replica databases.

### 5. Decoupled S3-Compatible Object Storage (`MinIO`)

- Stores user-uploaded assets independently from application containers.
- Provides local S3-compatible object storage.

---

## 🛠️ Infrastructure Stack

| Component      | Technology           |
| -------------- | -------------------- |
| Framework      | Laravel 13           |
| Runtime        | PHP 8.4 + FrankenPHP |
| Orchestration  | Docker Compose       |
| Proxy Server   | Nginx Alpine         |
| Database       | MySQL 8.0            |
| Caching Engine | Redis Alpine         |
| Storage Engine | MinIO                |

---

## 🚀 Getting Started

Follow the complete setup guide:

👉 **[BUILD_GUIDE.md](./BUILD_GUIDE.md)**
