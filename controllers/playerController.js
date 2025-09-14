import User from "../schema/schemaUser.js";
import Film from "../schema/schemaFilm.js"

const playerFilm = async (req, res) => {
    
    try {
        const userId = req.userId; // userId dal middleware auth
        const {filmSlug} = req.params; // slug del film dalla url

        const movie = await Film.findOne({ slug: filmSlug }); // recupero film da db 

        if (!movie) { // gestione in caso di film non trovato
            return res.status(404).json({message: "Film non disponibile"});
        };

        if (!movie.isPremium) { // gestione in caso di film gratuito accessibile a tutti
            return res.status(200).json({
            success: true,
            message: "Accesso consentito",
            film: {
                id: movie._id,
                title: movie.title}
            });
        };

        const user = await User.findById(userId); // recupero utente da db
    
        if (!user) { // gestione in caso di utente non trovato
            return res.status(401).json({message: "Accedi al tuo account premium per vedere il film"});
        };
    
        // accesso consentito
        res.status(200).json({
            success: true,
            message: "Accesso consentito - Film premium",
            film: {
                id: movie._id,
                title: movie.title
            }
        });

    } catch (error) {
        res.status(500).json({ message: "Errore del server" });
    }
};

export default playerFilm;


