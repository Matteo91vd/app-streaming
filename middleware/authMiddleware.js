import jwt from "jsonwebtoken";
import dotenv from "dotenv";

// recupero variabili d'ambiente
dotenv.config();

const authMiddleware = (req, res, next) => {
    
    try {
        
        const authHeader = req.headers.authorization;  // estrazione token dalla header della richiesta

        if (!authHeader || !authHeader.startsWith("Bearer")) { // se non c'è autorizzazione, rimanda la richiesta al 
            req.userId = null;                                 // controller in caso di film gratuito
            return next();
        };
        
        // verificare il token esiste
        if (!authHeader || !authHeader.startsWith("Bearer ")){
            return res.status(401).json({message: "Token mancante"});
        };

        const token = authHeader.substring(7);  // estrazione token "eliminando Bearer"

        // verifica se il token corrisponde - in caso di esito negati
        const decoded = jwt.verify(token, process.env.JWT_SECRET);

        req.userId = decoded.userId; // salva id utente nella richiesta
        next();

    } catch (error) {
        // token scaduto
        return res.status(401).json({message: "Token invalido o scaduto"});
    };
};

export default authMiddleware;