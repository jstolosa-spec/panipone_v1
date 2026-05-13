import express from "express";
import path from "path";
import { createServer as createViteServer } from "vite";
import Database from "better-sqlite3";
import bcrypt from "bcryptjs";
import jwt from "jsonwebtoken";
import { GoogleGenerativeAI } from "@google/generative-ai";
import dotenv from "dotenv";

dotenv.config();

const app = express();
const PORT = 3000;
const JWT_SECRET = process.env.JWT_SECRET || "panipone-secret-key-2026";

// Database Initialization
const db = new Database("panipone.db");
db.pragma("journal_mode = WAL");

// Initialize Gemini
const genAI = new GoogleGenerativeAI(process.env.GEMINI_API_KEY || "");

// Helper for database migrations
function migrate() {
  db.exec(`
    CREATE TABLE IF NOT EXISTS users (
      id TEXT PRIMARY KEY,
      email TEXT UNIQUE,
      password TEXT,
      role TEXT,
      name TEXT,
      resident_id TEXT,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS residents (
      id TEXT PRIMARY KEY,
      first_name TEXT,
      middle_name TEXT,
      last_name TEXT,
      birth_date DATE,
      gender TEXT,
      civil_status TEXT,
      address TEXT,
      household_id TEXT,
      is_voter BOOLEAN,
      is_senior BOOLEAN,
      is_pwd BOOLEAN,
      is_solo_parent BOOLEAN,
      contact_number TEXT,
      status TEXT DEFAULT 'active' -- active, deceased, moved
    );

    CREATE TABLE IF NOT EXISTS certificates (
      id TEXT PRIMARY KEY,
      type TEXT, -- clearance, residency, indigency, business
      resident_id TEXT,
      purpose TEXT,
      issued_by TEXT,
      issued_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      status TEXT DEFAULT 'pending' -- pending, approved, printed
    );

    CREATE TABLE IF NOT EXISTS blotters (
      id TEXT PRIMARY KEY,
      complainant_id TEXT,
      respondent_name TEXT,
      incident_type TEXT,
      description TEXT,
      location TEXT,
      incident_date DATETIME,
      status TEXT DEFAULT 'new', -- new, ongoing, resolved
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS businesses (
      id TEXT PRIMARY KEY,
      owner_id TEXT,
      business_name TEXT,
      business_type TEXT,
      address TEXT,
      permit_number TEXT,
      expiry_date DATE,
      status TEXT DEFAULT 'active'
    );

    CREATE TABLE IF NOT EXISTS service_listings (
      id TEXT PRIMARY KEY,
      provider_id TEXT, -- resident_id
      category TEXT,
      skill_name TEXT,
      description TEXT,
      is_hirable BOOLEAN DEFAULT true,
      rating REAL DEFAULT 0,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS appointments (
      id TEXT PRIMARY KEY,
      resident_id TEXT,
      service_type TEXT,
      appointment_date DATETIME,
      status TEXT DEFAULT 'scheduled',
      notes TEXT
    );

    CREATE TABLE IF NOT EXISTS attendance (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      personnel_id TEXT,
      timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
      type TEXT, -- IN, OUT
      verification_method TEXT DEFAULT 'facial_recognition'
    );

    CREATE TABLE IF NOT EXISTS announcements (
      id TEXT PRIMARY KEY,
      title TEXT,
      content TEXT,
      type TEXT, -- emergency, news, event
      published_by TEXT,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
  `);

  // Seed default users authoritative
  const roles = [
    { id: "admin-001", email: "admin@panipuan.gov", pass: "admin123", role: "admin", name: "System Administrator" },
    { id: "capt-001", email: "captain@panipuan.gov", pass: "captain123", role: "captain", name: "Capt. Nelson David" },
    { id: "sec-001", email: "secretary@panipuan.gov", pass: "secretary123", role: "secretary", name: "Sec. Maria Gonzales" },
    { id: "tanod-001", email: "tanod@panipuan.gov", pass: "tanod123", role: "tanod", name: "Tanod Pedro Penduko" },
    { id: "kagawad-001", email: "kagawad@panipuan.gov", pass: "kagawad123", role: "kagawad", name: "Kagawad Juan Dela Cruz" },
    { id: "res-001-user", email: "resident@panipone.ph", pass: "resident123", role: "resident", name: "John Q. Doe" },
  ];

  roles.forEach(u => {
    const hash = bcrypt.hashSync(u.pass, 10);
    // Use REPLACE to ensure passwords are correct if changed in code
    db.prepare("INSERT OR REPLACE INTO users (id, email, password, role, name) VALUES (?, ?, ?, ?, ?)")
      .run(u.id, u.email, hash, u.role, u.name);
  });

  // Seed initial residents if empty
  const residentsCount = db.prepare("SELECT COUNT(*) as count FROM residents").get() as any;
  if (residentsCount.count === 0) {
    const residents = [
      ["RES-001", "John", "Q.", "Doe", "1990-05-15", "Male", "Married", "St. 4, Panipuan", "H-101", 1, 0, 0, 0, "09123456789"],
      ["RES-002", "Maria", "S.", "Santos", "1985-11-22", "Female", "Single", "Main Rd, Panipuan", "H-102", 1, 0, 0, 1, "09123333333"],
      ["RES-003", "Leo", "M.", "Dizon", "2005-02-10", "Male", "Single", "Calle Uno, Panipuan", "H-103", 0, 0, 0, 0, "09123444444"]
    ];
    const stmt = db.prepare("INSERT INTO residents (id, first_name, middle_name, last_name, birth_date, gender, civil_status, address, household_id, is_voter, is_senior, is_pwd, is_solo_parent, contact_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    residents.forEach(r => stmt.run(r));
  }

  // Seed initial services
  const servicesCount = db.prepare("SELECT COUNT(*) as count FROM service_listings").get() as any;
  if (servicesCount.count === 0) {
    const services = [
      ["S-001", "RES-001", "Carpentry", "Custom Furniture", "Crafting quality tables and chairs.", 1, 4.9],
      ["S-002", "RES-002", "Tutoring", "Math & Science", "K-12 academic support.", 1, 4.8]
    ];
    const stmt = db.prepare("INSERT INTO service_listings (id, provider_id, category, skill_name, description, is_hirable, rating) VALUES (?, ?, ?, ?, ?, ?, ?)");
    services.forEach(s => stmt.run(s));
  }
}

migrate();

app.use(express.json());

// Authentication Middleware
const authenticateToken = (req: any, res: any, next: any) => {
  const authHeader = req.headers['authorization'];
  const token = authHeader && authHeader.split(' ')[1];

  if (!token) return res.sendStatus(401);

  jwt.verify(token, JWT_SECRET, (err: any, user: any) => {
    if (err) return res.sendStatus(403);
    req.user = user;
    next();
  });
};

// API Routes
app.get("/api/health", (req, res) => {
  res.json({ status: "ok" });
});

// Authentication
app.post("/api/auth/login", (req, res) => {
  const { email, password } = req.body;
  const user = db.prepare("SELECT * FROM users WHERE email = ?").get(email) as any;

  if (!user || !bcrypt.compareSync(password, user.password)) {
    return res.status(401).json({ error: "Invalid email or secret key" });
  }

  const token = jwt.sign({ id: user.id, role: user.role, name: user.name }, JWT_SECRET, { expiresIn: "24h" });
  res.json({ token, user: { id: user.id, role: user.role, name: user.name } });
});

// Residents (Protected)
app.get("/api/residents", authenticateToken, (req, res) => {
  const residents = db.prepare("SELECT * FROM residents").all();
  res.json(residents);
});

app.post("/api/residents", authenticateToken, (req, res) => {
  const { id, first_name, last_name, middle_name, birth_date, gender, address, contact_number } = req.body;
  db.prepare("INSERT INTO residents (id, first_name, last_name, middle_name, birth_date, gender, address, contact_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
    .run(id, first_name, last_name, middle_name, birth_date, gender, address, contact_number);
  res.status(201).json({ success: true });
});

// Attendance IoT Simulation
app.post("/api/iot/attendance", (req, res) => {
  const { personnel_id, type } = req.body;
  // Simulating facial recognition verification
  db.prepare("INSERT INTO attendance (personnel_id, type) VALUES (?, ?)")
    .run(personnel_id, type);
  res.json({ status: "success", message: `Logged ${type} for ${personnel_id}` });
});

app.get("/api/attendance/logs", authenticateToken, (req, res) => {
  const logs = db.prepare(`
    SELECT a.*, u.name as personnel_name 
    FROM attendance a 
    LEFT JOIN users u ON a.personnel_id = u.id 
    ORDER BY timestamp DESC
  `).all();
  res.json(logs);
});

// AI Chatbot
app.post("/api/ai/chat", authenticateToken, async (req: any, res: any) => {
  const { message, context = "resident" } = req.body;
  
  try {
    let systemInstruction = "";
    if (context === "resident") {
      systemInstruction = `You are PanipOne Concierge, an AI assistant for Barangay Panipuan. 
      Help residents with document requirements, local service recommendations (plumbers, etc.), and filing reports. 
      Keep answers helpful and professional.`;
    } else if (context === "official") {
      systemInstruction = `You are PanipOne Logistics, an AI assistant for Barangay Panipuan officials. 
      Help with reports, analytics, and policy information.`;
    }

    const model = genAI.getGenerativeModel({ 
      model: "gemini-2.0-flash",
      systemInstruction: systemInstruction
    });

    const result = await model.generateContent(message);
    const response = await result.response;
    res.json({ text: response.text() });
  } catch (error) {
    console.error("AI Error:", error);
    res.status(500).json({ error: "AI Assistant unavailable" });
  }
});

// Service Marketplace
app.get("/api/services", (req, res) => {
  const services = db.prepare(`
    SELECT s.*, r.first_name || ' ' || r.last_name as provider_name 
    FROM service_listings s
    JOIN residents r ON s.provider_id = r.id
    WHERE is_hirable = 1
  `).all();
  res.json(services);
});

// Announcements
app.get("/api/announcements", (req, res) => {
  const announcements = db.prepare("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 10").all();
  res.json(announcements);
});

// Dashboard Stats
app.get("/api/stats", authenticateToken, (req, res) => {
  const totalResidents = db.prepare("SELECT COUNT(*) as count FROM residents").get() as any;
  const pendingCerts = db.prepare("SELECT COUNT(*) as count FROM certificates WHERE status = 'pending'").get() as any;
  const activeBusinesses = db.prepare("SELECT COUNT(*) as count FROM businesses WHERE status = 'active'").get() as any;
  
  res.json({
    totalResidents: totalResidents.count,
    pendingReports: pendingCerts.count,
    totalBusinesses: activeBusinesses.count,
    activeCertificates: 12, // Dummy for now
    genderData: [
      { name: 'Male', value: 680 },
      { name: 'Female', value: 740 },
    ],
    attendanceTrend: [
      { day: 'Mon', count: 12 },
      { day: 'Tue', count: 15 },
      { day: 'Wed', count: 10 },
      { day: 'Thu', count: 18 },
      { day: 'Fri', count: 22 },
    ]
  });
});

// Vite Middleware for development
async function startServer() {
  if (process.env.NODE_ENV !== "production") {
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: "spa",
    });
    app.use(vite.middlewares);
  } else {
    const distPath = path.join(process.cwd(), "dist");
    app.use(express.static(distPath));
    app.get("*", (req, res) => {
      res.sendFile(path.join(distPath, "index.html"));
    });
  }

  app.listen(PORT, "0.0.0.0", () => {
    console.log(`Server running on http://localhost:${PORT}`);
  });
}

startServer();
