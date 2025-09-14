import User from "../schema/schemaUser.js";

const registerUser = async (req, res) => {

    try {
        const {nome, cognome, email, password, privacy} = req.body; // recupero dati dal form

        // validazione campi
        if ( !nome || nome.trim().length < 4 || password.length < 8 || !cognome.trim() || !privacy) {
            return res.status(400);
        };

        // controllo se email è già esistente su db
        const existingUser = await User.findOne({ email });
        if(existingUser) {
            return res.status(409);
        };

        // creazione su schema
        const newUser = new User({
            nome: nome,
            cognome: cognome,
            email: email,
            password: password,
            privacy: true
        });

        // salvataggio dati su mongodb
        const savedUser = await newUser.save();

        res.status(201).json({message: "Registrazione completata"});

    } catch (error) {
        console.error(`Errore nella registrazione: ${error.message}`);
        res.status(500).json({message: "Errore durante la registrazione"});
    };
};

export default registerUser;