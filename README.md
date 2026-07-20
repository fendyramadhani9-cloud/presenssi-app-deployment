

# 📋 Presensi App Deployment with Docker & AWS

Deployment project of a PHP-based Student Attendance Application using Docker and Amazon Web Services (AWS).

This project demonstrates how a multi-container application can be deployed to AWS using Docker Compose, Nginx Reverse Proxy, Amazon EC2, Application Load Balancer (ALB), and Auto Scaling Group (ASG).

---

## 🚀 Architecture

```
                Internet
                    │
                    ▼
     Application Load Balancer (ALB)
                    │
                    ▼
              Amazon EC2 Instance
                    │
                    ▼
          Docker Compose Environment
    ┌───────────────────────────────────┐
    │             Nginx                 │
    ├──────────────┬────────────────────┤
    │              │                    │
    ▼              ▼                    │
Frontend       Backend                  │
                     │                  │
                     ▼                  │
                  MySQL Database        │
    └───────────────────────────────────┘
```

---

## 🛠️ Technologies Used

- Docker
- Docker Compose
- Nginx
- PHP
- MySQL
- Ubuntu Server
- Amazon EC2
- Amazon VPC
- Security Group
- Internet Gateway
- Route Table
- Application Load Balancer (ALB)
- Target Group
- Launch Template
- Auto Scaling Group (ASG)

---

## 📂 Project Structure

```
presenssi-app-deployment/
│
├── backend/
│   ├── api/
│   ├── config/
│   ├── Dockerfile
│   └── config.php
│
├── frontend/
│   ├── css/
│   ├── includes/
│   ├── Dockerfile
│   ├── index.php
│   ├── login.php
│   └── ...
│
├── mysql/
│   ├── init/
│   └── Dockerfile
│
├── nginx/
│   ├── default.conf
│   └── Dockerfile
│
├── docker-compose.yml
├── .env
└── README.md
```

---

## ⚙️ Features

- Multi-container architecture
- Docker Compose deployment
- Nginx Reverse Proxy
- PHP + MySQL application
- Docker Networking
- AWS EC2 Deployment
- Application Load Balancer
- Health Check Configuration
- Auto Scaling Group
- Self-healing infrastructure

---

## 📦 Local Deployment

Clone this repository

```bash
git clone https://github.com/fendyramadhani9-cloud/presenssi-app-deployment.git
```

Go to project directory

```bash
cd presenssi-app-deployment
```

Run Docker Compose

```bash
docker compose up --build -d
```

Check running containers

```bash
docker ps
```

Open browser

```
http://localhost
```

---

## ☁️ AWS Deployment

Infrastructure used:

- Amazon VPC
- Public Subnet
- Internet Gateway
- Route Table
- Security Group
- Amazon EC2 (Ubuntu)
- Docker Engine
- Docker Compose
- Application Load Balancer
- Target Group
- Launch Template
- Auto Scaling Group

Deployment Flow

1. Create AWS networking (VPC, Subnet, IGW, Route Table)
2. Launch Ubuntu EC2
3. Install Docker & Docker Compose
4. Clone repository
5. Run Docker Compose
6. Configure Application Load Balancer
7. Configure Target Group Health Check
8. Create Launch Template
9. Create Auto Scaling Group

---

## 🔄 Request Flow

```
Client
   │
   ▼
Application Load Balancer
   │
   ▼
Amazon EC2
   │
   ▼
Nginx Reverse Proxy
   │
 ┌─┴─────────────┐
 ▼               ▼
Frontend      Backend
                  │
                  ▼
              MySQL
```

---

## 📸 Deployment Result

✔ Application running with Docker Compose

✔ Healthy Target Group

✔ Accessible through Application Load Balancer

✔ Auto Scaling Group configured

✔ Reverse Proxy using Nginx

---

## 📚 What I Learned

Throughout this project, I gained hands-on experience in:

- Docker & Docker Compose
- Container Networking
- Reverse Proxy with Nginx
- Deploying applications on AWS
- Load Balancing
- Health Checks
- Infrastructure Design
- Auto Scaling
- Basic DevOps Workflow

---
NOTEE !!!
When deploying to AWS, it is better to separate the MySQL container and switch to an AWS MySQL database service; otherwise, adding EC2 instances also adds containers, resulting in each EC2 instance having its own database and leading to inconsistent results.

## 👨‍💻 Author

**Fendy Ramadhani**

GitHub:
https://github.com/fendyramadhani9-cloud

Email: fendyramadhani9@gmail.com


---

## ⭐ If you find this project useful, don't forget to leave a Star!
