const express = require("express");
const bodyParser = require("body-parser");
const path = require("path");

const app = express();

// Middleware
app.use(bodyParser.urlencoded({ extended: true }));
app.use(express.static(path.join(__dirname, "public")));

// Set EJS sebagai view engine
app.set("view engine", "ejs");

// Route GET /register → tampilkan form register
app.get("/register", (req, res) => {
    res.render("pages/register");
});

// Route POST /register → proses data
app.post("/register", (req, res) => {
    const { name, email, password } = req.body;

    if (!name || !email || !password) {
        return res.send("Semua field wajib diisi!");
    }

    console.log("User registered:", { name, email, password });
    res.render("pages/success", { name });
});

// Jalankan server
const PORT = 6660;
app.listen(PORT, () => {
    console.log(`Server berjalan di http://localhost:${PORT}`);
});
