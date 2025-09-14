import Film from "../schema/schemaFilm.js";

const getAllFilms = async (req, res) => {

    try{
        const allFilm = await Film.find(); // il metodo find() di mongoose estrae i documenti in mongodb li parsa in oggetto js 
        res.json(allFilm);                 // e li salva dentro un array, risultato finale un array di oggetti!!
    } catch (error) {
        res.status(500).json({message: `Errore nel database: ${error.message}`});
    };
};

export default getAllFilms;