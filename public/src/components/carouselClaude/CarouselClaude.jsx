import React, { useState, useRef, useContext } from 'react';
import Carousel from 'react-multi-carousel';
import { MoviesContext } from '../../context/MoviesContext';
import 'react-multi-carousel/lib/styles.css';
import './CarouselClaude.css';

function CarouselClaude({ category, title }) {
  // Accesso ai dati dei film dal context
  const { movies } = useContext(MoviesContext);
  
  // Filtra i film per la categoria specificata
  const filteredMovies = movies.filter(movie => 
    movie.categories && movie.categories.includes(category)
  );
  
  // Stato per tenere traccia della card aperta
  const [expandedCardId, setExpandedCardId] = useState(null);
  
  // Ref per gestire il timer di apertura
  const timerRef = useRef(null);
  
  // Configurazione responsiva del carousel
  const responsive = {
    superLarge: { breakpoint: { max: 4000, min: 1600 }, items: 7, partialVisibilityGutter: 40 },
    desktop: { breakpoint: { max: 1600, min: 1200 }, items: 6, partialVisibilityGutter: 30 },
    laptop: { breakpoint: { max: 1200, min: 900 }, items: 5, partialVisibilityGutter: 30 },
    tablet: { breakpoint: { max: 900, min: 600 }, items: 3, partialVisibilityGutter: 20 },
    mobile: { breakpoint: { max: 600, min: 0 }, items: 2, partialVisibilityGutter: 10 }
  };
  
  // Gestione dell'apertura della card con delay
  const handleCardMouseEnter = (id) => {
    // Pulisci ogni timer esistente
    if (timerRef.current) {
      clearTimeout(timerRef.current);
    }
    
    // Imposta un nuovo timer
    timerRef.current = setTimeout(() => {
      setExpandedCardId(id);
    }, 800); // Delay di 800ms
  };
  
  // Gestione della chiusura della card
  const handleCardMouseLeave = () => {
    // Pulisci il timer quando il mouse esce
    if (timerRef.current) {
      clearTimeout(timerRef.current);
      timerRef.current = null;
    }
    
    // Chiudi la card
    setExpandedCardId(null);
  };
  
  // Se non ci sono film per questa categoria
  if (filteredMovies.length === 0) {
    return (
      <div className="movie-carousel-container">
        <h2 className="category-title">{title || category}</h2>
        <div className="no-movies-message">Nessun film trovato in questa categoria</div>
      </div>
    );
  }
  
  return (
    <div className="movie-carousel-container">
      {/* Titolo della categoria */}
      <h2 className="category-title">{title || category}</h2>
      
      {/* Carousel di film */}
      <Carousel
        responsive={responsive}
        infinite={filteredMovies.length > 7}
        containerClass="carousel-container"
        itemClass="carousel-item"
        sliderClass="carousel-track"
        renderButtonGroupOutside={true}
        arrows={true}
        removeArrowOnDeviceType={["tablet", "mobile"]}
        showDots={false}
        partialVisible={true}
        autoPlay={false}
      >
        {filteredMovies.map(movie => (
          <div 
            key={movie._id}
            className="movie-card-wrapper"
            onMouseEnter={() => handleCardMouseEnter(movie._id)}
            onMouseLeave={handleCardMouseLeave}
          >
            {/* Card di base */}
            <div className="movie-card">
              <div className="poster-container">
                <img 
                  src={movie.posterImage} 
                  alt={movie.title} 
                  className="movie-poster"
                  loading="lazy"
                />
                <div className="hover-overlay">
                  <button className="play-button">▶</button>
                </div>
              </div>
              <div className="movie-info">
                <h3 className="movie-title">{movie.title}</h3>
                <div className="movie-meta">
                  <span className="movie-year">{movie.year}</span>
                  <span className="movie-duration">{movie.duration}</span>
                </div>
                <div className="movie-rating">
                  <span className="star">★</span>
                  <span className="rating-value">{movie.rating}</span>
                </div>
              </div>
            </div>
            
            {/* Card espansa con rendering condizionale */}
            {expandedCardId === movie._id && (
              <div className="expanded-card">
                <div className="expanded-card-content">
                  <div className="expanded-header">
                    <h3 className="expanded-title">{movie.title}</h3>
                    <button 
                      className="close-button"
                      onClick={() => setExpandedCardId(null)}
                    >
                      ×
                    </button>
                  </div>
                  
                  <div className="expanded-body">
                    <div className="expanded-poster">
                      <img 
                        src={movie.posterImage} 
                        alt={movie.title} 
                        className="expanded-poster-img"
                      />
                    </div>
                    
                    <div className="expanded-details">
                      <div className="expanded-meta">
                        <span className="expanded-year">{movie.year}</span>
                        <span className="expanded-duration">{movie.duration}</span>
                        <span className="expanded-rating">
                          <span className="star">★</span> {movie.rating}
                        </span>
                      </div>
                      
                      <div className="expanded-genres">
                        {movie.genre && movie.genre.map((g, i) => (
                          <span key={i} className="genre-tag">{g}</span>
                        ))}
                      </div>
                      
                      <p className="expanded-description">
                        {movie.description || "Nessuna descrizione disponibile"}
                      </p>
                      
                      <div className="expanded-actions">
                        <button className="watch-button">Guarda Ora</button>
                        <button className="details-button">Dettagli</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            )}
          </div>
        ))}
      </Carousel>
    </div>
  );
}

export default CarouselClaude;

//componente realizzato da claude.ai nel tentativo di risolvere il problema della card espansa 
// (gestita tramite rendering condizionale) per evitare l'overflow sull'asse Y
//componente non implementato