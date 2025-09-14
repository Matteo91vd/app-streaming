import React, { useState, useReducer, useContext, useRef } from "react";
import { MoviesContext } from "../../context/MoviesContext";
import { useNavigate } from "react-router-dom";
import "./Categories.css";

function Categories() {
    const {movies} = useContext(MoviesContext);
    const moviesFree = movies.filter(movie => movie.isFree);

    // gestione scorrimento con useState
    // const [offsetX, setOffsetX] = useState(0);

    // const nextOffset = () => setOffsetX(prev => {
    //     if (prev === -1800) return prev
    //     else return prev - 600});

    // const prevOffset = () => setOffsetX(prev => {
    //     if (prev === 1200) return prev
    //     else return prev + 600});  

    
    // gestione scorrimento con useReducer
    const nextScroll = "next";
    const prevScroll = "prev";

    const handleOffset = (state, action) => {
        switch (action.type) {
            case nextScroll:
                if (state.offsetX === -1800) return state
                else return{...state, offsetX: state.offsetX + state.nextOffset}

            case prevScroll:
                if (state.offsetX === 1200) return state
                else return{...state, offsetX: state.offsetX + state.prevOffset}    

        default:
            return state
        }
    };

    const initialState = { offsetX: 0, nextOffset: -600, prevOffset: 600};
    const [state, dispatch] = useReducer(handleOffset, initialState);

    const handleNext = () => dispatch({type: nextScroll});
    const handlePrev = () => dispatch({type: prevScroll});

    // gestione rendering condizionale card film
    const [open, setOpen] = useState(0);
    const timerRef = useRef(null);
    const handleOpen = (id) => {
        // Pulisci il timer precedente se esiste
        if (timerRef.current) {
            clearTimeout(timerRef.current);
        }
        
        // Imposta il nuovo timer
        timerRef.current = setTimeout(() => {
            setOpen(id);
        }, 1000);
    };
    
    const resetOpen = () => {
        // Pulisci il timer quando si esce
        if (timerRef.current) {
            clearTimeout(timerRef.current);
            timerRef.current = null;
        }
        setOpen(0);
    };

    //gestione route CardFilmPreview
    const navigate = useNavigate();
  
    const handleCardClick = (slug) => {
        navigate(`/movie/${slug}`)};

    return(
        <section className="categories-container">
            <div className="categories-title"><h3>Gratis</h3></div>
            <div className="next" onClick={handleNext}><img src="https://img.icons8.com/?size=100&id=1806&format=png&color=FA5252" alt="prev-icon" /></div>
            <div className="prev" onClick={handlePrev}><img src="https://img.icons8.com/?size=100&id=61&format=png&color=FA5252" alt="next-icon" /></div>
            <div className="film-container" style={{transform: `translateX(${state.offsetX}px)`}}>
                {moviesFree.map((movie) => (
                    <div key={movie._id} className="card-film-free" onMouseEnter={() => handleOpen(movie._id)} onMouseLeave={resetOpen} onClick={() => handleCardClick(movie.slug)}>
                        <img src={movie.posterImage} alt="icon-film" />
                        <div className={`card-film ${open === movie._id ? "card-film-open" : "card-film-close"}`} >
                            <div className="card-film-img"><img src={movie.posterImage} alt="icon-film" /></div>
                            <div className="card-film-details">
                                <span>{movie.genre.join(", ")} - {movie.duration}</span>
                                <button>{movie.title}</button>
                                <p>{movie.description}</p>
                                <div className="card-film-rating"><img src="https://img.icons8.com/?size=100&id=zWBbi62CYIKH&format=png&color=FAB005" alt="icon-rating" /><span>{movie.rating}</span></div>
                            </div>    
                        </div>  
                    </div>))
                }
            </div>   
        </section>
    )
};

export default Categories;

// componente sviluppato senza libreria per scorrimento card, per esercitazione,
// gestione scorrimento affidata a useReducer per fare pratica con questo hook
