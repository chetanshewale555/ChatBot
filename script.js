// server.js
import express from "express";
import sqlite3 from "sqlite3";
import { open } from "sqlite";
import cors from "cors";

const app = express();
const PORT = 3000;

// Middleware
app.use(express.json());
app.use(cors());
app.use(express.static(".")); // serve index.html and other files

// Initialize Database
let db;
(async () => {
  db = await open({
    filename: "./database.db",
    driver: sqlite3.Database
  });

  // Create contacts table if it doesn't exist
  await db.exec(`
    CREATE TABLE IF NOT EXISTS contacts (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT,
      email TEXT,
      message TEXT,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
  `);
})();

// API route to save contact form data
app.post("/api/contact", async (req, res) => {
  const { name, email, message } = req.body;
  if (!name || !email || !message) {
    return res.status(400).json({ error: "All fields are required." });
  }

  try {
    await db.run("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)", [name, email, message]);
    res.json({ message: "Your message has been saved successfully!" });
  } catch (error) {
    console.error(error);
    res.status(500).json({ error: "Error saving message." });
  }
});

// (Optional) View all messages
app.get("/api/contacts", async (req, res) => {
  const rows = await db.all("SELECT * FROM contacts ORDER BY created_at DESC");
  res.json(rows);
});

app.listen(PORT, () => console.log(`🌿 Server running at http://localhost:${PORT}`));
