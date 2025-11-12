// Import required modules
const express = require('express');
const path = require('path');

// Create an Express app
const app = express();

// Set port
const PORT = 3000;

// Serve all static files (HTML, CSS, JS, images)
app.use(express.static(__dirname));

// Default route -> index.html
app.get('/', (req, res) => {
  res.sendFile(path.join(__dirname, 'index.html'));
});

// Start the server
app.listen(PORT, () => {
  console.log(`✅ Server running at http://localhost:${PORT}`);
});
