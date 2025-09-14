import Utenti from "../schema/schemaUser.js";
import bcrypt from "bcrypt";
import jwt from "jsonwebtoken";

const login = async (req, res) => {
    try {
        const {email, password} = req.body; // estrai da form i valori email password

        if (!email.trim() || !password.trim()) {
            return res.status(400).json({message: "Inserisci email e password"}); // validazione dei valori scritti sul form
        };

        const user = await Utenti.findOne({email: email}); // ricerca utente nel database con la email

        if (!user) {
            return res.status(401).json({message: "Credenziali invalide"}); // verifica email se corrisponde a quella su db
        };

        const passwordDecrypt = await bcrypt.compare(password, user.password); // decriptaggio pass salvata nel db e confronto con quella inserita

        if (!passwordDecrypt) {
            return res.status(401).json({message: "Credenziali invalide"}); // gestione password errata inserita dal client
        };

        // creazione token    
        const token = jwt.sign(
            {userId: user._id}, // payload
            process.env.JWT_SECRET, // chiave segreta
            {expiresIn: "24h"} // opzioni - tempo di validità
        );
    
        res.status(200).json({
            message: "Login effettuato",
            token: token,        // Per le prossime richieste (viene salvato in local storage dal browser)
            user: {              // Per l'interfaccia utente
            nome: user.nome,
            email: user.email}
        });

    } catch (error) {
        res.status(500).json({message: `Errore server: ${error}`})
    };
};

export default login;

// NOTA --- il messaggio credenziali invalide è più sicuro di messaggi più specifici (email invalida, password invalida) 
//          per eventuali tentativi di intrusione