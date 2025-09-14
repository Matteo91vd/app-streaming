import express from "express";
import path from "path";
import {fileURLToPath} from "url";
import dotenv from "dotenv";
import mongoose from "mongoose";
import getAllFilms from "./controllers/filmController.js"; // controller recupero tutti i film dal db
import registerUser from "./controllers/registerController.js"; // controller registrazione utente
import login from "./controllers/authController.js";  // controller login utente
import authMiddleware from "./middleware/authMiddleware.js"; // middleware verifica token
import playerFilm from "./controllers/playerController.js"; // controller player film

dotenv.config();

const app = express();
const PORT = process.env.PORT || 3000;

// connessione a mongodb
const dbConnect = async () => {
    await mongoose.connect(process.env.MONGODB_URI);
    console.log("MongoDb connesso!!");
};

dbConnect();

// middleware recupero percorsi file
const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// middleware per parsing json
app.use(express.json());

// middleware per servire file statici 
app.use(express.static(path.join(__dirname, "dist")));


// chiamata get alla home della SPA
app.get("/", (req, res) => {
    res.sendFile(path.join(__dirname, "dist", "index.html"));
});

// chiamata get per recupero film da mongodb
app.get("/api/films", getAllFilms);

// chiamata post per registrazione utente
app.post("/api/register", registerUser);

// chiamata post per login utente
app.post("/api/login", login);

// chiamata get per player film
app.get("/api/player/:filmSlug", authMiddleware, playerFilm);

// chiamata get catch-all alla home della SPA per gestire i route interni a react (lascia sempre per ultima)
// app.get("*", (req, res) => {
//     res.sendFile(path.join(__dirname, "dist", "index.html"));
// });  ---- NOTA ---- non funzionante con la versione di express 5.1.0 , il server non parte se attiva!!

// avvio server
app.listen(PORT, () => {
    console.log(`Server in ascolto alla porta ${PORT}`);   
});