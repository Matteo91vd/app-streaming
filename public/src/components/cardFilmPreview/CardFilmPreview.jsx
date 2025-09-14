import React, {useState, useContext} from "react";
import { useNavigate, useParams } from "react-router-dom";
import "./CardFilmPreview.css";
import MoviesContext from "../../context/MoviesContext";
import test from "../../assets/video/test.mp4";
import axios from "axios";

function CardFilmPreview() {
    //importa array film
    const {movies} = useContext(MoviesContext);
    //recupero parametro id da url ( :slug dalla rotta /movie/:slug)
    const {slug} = useParams();
    //estraiamo il film corrispondente allo slug dall'array movies
    const movie = movies.find(movie => movie.slug === slug)

    //gestione ritorno home
    const navigate = useNavigate();
    const handleClose = () => {
        navigate("/")
    };

    //gestione apertuta chiusura trailer
    const [trailer, setTrailer] = useState(false);

    const HandleTrailer = () => setTrailer(!trailer);

    // funzione per controllo accesso a utente premium
    const checkAccess = async (movieSlug) => {
        try {
            const token = localStorage.getItem("token");

            // configura la richiesta d'accesso se il token esiste
            const config = {};
            if (token && token !== "null" && token.trim() !== "") {
                config.headers = {"Authorization": `Bearer ${token}`};
            };

            const response = await axios.get(`/api/player/${movieSlug}`, config);

            if (response.data.success) {
                navigate(`/player/${movieSlug}`);
            }
            else {
                navigate("/login");
            };

        } catch (error) {
            console.error(`Errore ${error.response?.data?.message}` || error.message);

            if (error.response?.status === 401) {
                console.log("Accesso negato");
                navigate("/login");
            } 
            else if (error.response?.status === 404) {
                console.log("Film non trovato");
                navigate("/");

            } else {
                // Altri errori
                alert("Errore di connessione. Riprova.");
            };
        };
    };


    return(
        <article className="film-previw-container">
            <div className="content-1">
                <button onClick={handleClose}>X</button>
                <h2>{movie.title}</h2>
                <img src="https://images.unsplash.com/photo-1585951237318-9ea5e175b891?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="icon-film" className={trailer ? "cover" : ""}/>
                { trailer && ( <video src={test} controls></video>)}
            </div>
            <div className="content-2">
                <button onClick={() => checkAccess(movie.slug)}>Riproduci <img src="https://img.icons8.com/?size=100&id=59756&format=png&color=40C057" alt="icon-play" /></button>
                <p>{movie.genre.join(", ")}, {movie.categories.join(", ")}</p>
                <p>{movie.year}</p>
                <p>{movie.duration}</p>
                <p>{movie.director}</p>
                <button id="trailer-button" onClick={HandleTrailer}>Vedi Trailer &gt;&gt;</button>
            </div>
            <div className="content-3">
                <p>⭐ {movie.rating} <span>Video 4K</span><span>Audio 5.1 Dolby Surround</span></p>
                <p>{movie.description}</p>
            </div>
        </article>
    )
};

export default CardFilmPreview;

