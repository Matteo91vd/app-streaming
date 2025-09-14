import { useContext, useMemo } from "react";
import { useNavigate, useSearchParams } from "react-router-dom";
import "./SearchFilm.css";
import {MoviesContext} from "../../context/MoviesContext"
import {SearchContext} from "../../context/SearchContext"


function SearchFilm() {

    //importazione context
    const {movies} = useContext(MoviesContext);
    const {search} = useContext(SearchContext);
    const [searchParams] = useSearchParams();

    // Leggi il termine di ricerca dalla query string come backup
    const searchTerm = search || searchParams.get('q') || ''

    //filtraggio ricerca film
    // const searchMovies = movies.filter(movie => movie.title.toLowerCase().includes(search.toLowerCase()));

    // Filtro i film in base alla ricerca
    const filteredMovies = useMemo(() => {
        if (!searchTerm.trim()) {
            return [];
        }
        
        return movies.filter(movie => 
            movie.title.toLowerCase().includes(searchTerm.toLowerCase())
        );
    }, [movies, searchTerm]);

     //gestione routing CardFilmPreviw
      const navigate = useNavigate();
            
      const handleCard = (id) => {
        navigate(`/movie/${id}`)};

    return(
        <article className="search-film-section">
            <div className="search-film-container">
                <h2>Risultati per "{search}"</h2>
                {filteredMovies.length === 0  && (<h2>Nessun risultato trovato</h2>)}
                {filteredMovies.map(movie => (
                    <div key={movie._id} className="search-slide" onClick={() => handleCard(movie._id)}>
                        <div className="search-card" >
                            <img src={movie.posterImage} alt={movie.title} className="search-poster" />
                            <div className="search-info">
                                <h3 className="search-title">{movie.title}</h3>
                                <div className="search-details">
                                    <span className="search-year">{movie.year}</span>
                                    <span className="search-duration">{movie.duration}</span>
                                </div>
                                <div className="search-rating">
                                    <span>⭐ {movie.rating}</span>
                                </div>
                            </div>
                        </div>
                    </div>)
                )}
            </div>
        </article>
    );
};

export default SearchFilm;