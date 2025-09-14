import {useState, useRef, useContext, useEffect} from "react";
import "./PlayerFilm.css";
import videoPlayer from "../../assets/video/test.mp4";
import { useNavigate, useParams } from "react-router-dom";
import MoviesContext from "../../context/MoviesContext";

function PlayerFilm() {

    //gestione titolo e button uscita
    const [visible, setVisible] = useState(false);
    const visibleTimer = useRef(null);

    const handleVisible = () => {
        setVisible(true);
        clearTimeout(visibleTimer.current);

        visibleTimer.current = setTimeout(() => {setVisible(false)}, 2600);
    };

    //recupero parametro slug da url
    const {slug} = useParams();
    //recupero array film con context
    const {movies} = useContext(MoviesContext);
    //filro per recuperare film specifico
    const movie = movies.find(movie => movie.slug === slug);
    //gestione ritorno a componente precedente
    const navigate = useNavigate();
    const closePlayer = (slugFilm) => navigate(`/movie/${slugFilm}`);

    return(
        <article className="player-container" onMouseMove={handleVisible}>
            <div className={`legend-film ${visible ? "legend-film-visible" : ""}`}><button onClick={() => closePlayer(slug)}><img src="https://img.icons8.com/?size=100&id=39776&format=png&color=FFFFFF" alt="close-icon" title="Chiudi riproduzione" /></button><h2>{movie.title}</h2></div>
            <video src={videoPlayer} controls autoPlay controlslist="nodownload"></video>
        </article>
    )
};

export default PlayerFilm;