import React, { useContext, useState, useRef } from 'react';
import Slider from 'react-slick';
import { useNavigate } from 'react-router-dom';
import { MoviesContext } from '../../context/MoviesContext';
import "slick-carousel/slick/slick.css"; 
import "slick-carousel/slick/slick-theme.css";
import './CategoriesSlick.css';

function CategoriesSlick({ category }) {
 
  //importato l'array dei film dal context
  const { movies } = useContext(MoviesContext);
  //filtrati solo i film per categoria
  const filteredMovies = movies.filter(movie => movie.categories.includes(category));
  
  // gestione della card condizionale - non implementata
  // const [openCard, setOpenCard] = useState("");
  // const openTimer = useRef(null);

  // const handleOpenCard = (id) => {
  //   if (openTimer.current) {
  //     clearTimeout(openTimer.current)};

  //   openTimer.current = setTimeout(() => {
  //     setOpenCard(id)}, 1000);
  // };

  // const resetOpenCard = () => {
  //     if (openTimer.current) {
  //       clearTimeout(openTimer.current);
  //       openTimer.current = null};
  //     setOpenCard("");
  //   };

  // Configurazione dello slider
  const settings = {
    dots: false,
    infinite: filteredMovies.length > 7,
    speed: 500,
    slidesToShow: 7,
    slidesToScroll: 1,
    initialSlide: 0,
    lazyLoad: 'ondemand',
    responsive: [
      {
        breakpoint: 1280,
        settings: {
          slidesToShow: 5,
          slidesToScroll: 1,
        }
      },
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 4,
          slidesToScroll: 1,
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 1,
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 1
        }
      }
    ]
  };

  //gestione routing CardFilmPreviw
  const navigate = useNavigate();
        
  const handleCard = (slug) => {
    navigate(`/movie/${slug}`)};
   
  return (
    <section className="category-container">
      <h2 className="category-title">{category.charAt(0).toUpperCase() + category.slice(1)}</h2>
      
      <div className="slider-container">
        <Slider {...settings}>
          {filteredMovies.map(movie => (
            <div key={movie._id} className="movie-slide" onClick={() => handleCard(movie.slug)}>
              <div className="movie-card" >
                {/* {openCard === movie.id && (
                  <div className="movie-card-open"> 
                    card aperta non implementata per conflitto di regole css con la libreria react-slick
                  </div>
                )} */}
                <img src={movie.posterImage} alt={movie.title} className="movie-poster" />
                <div className="movie-info">
                  <h3 className="movie-title">{movie.title}</h3>
                  <div className="movie-details">
                    <span className="movie-year">{movie.year}</span>
                    <span className="movie-duration">{movie.duration}</span>
                  </div>
                  <div className="movie-rating">
                    <span>⭐ {movie.rating}</span>
                  </div>
                </div>
              </div>
            </div>
          ))}
        </Slider>
      </div>
    </section>
  );
}

export default CategoriesSlick;