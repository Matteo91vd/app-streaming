import React, { useContext } from "react";
import { MoviesContext } from "../../context/MoviesContext";
import { Swiper, SwiperSlide } from 'swiper/react';
import { Navigation, Pagination, Autoplay, EffectFade } from 'swiper/modules';

// Import Swiper styles
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/effect-fade';
import "./Slide.css";

function Slide() {
  const { movies } = useContext(MoviesContext);
  
  const featuredMovies = movies.slice(0, 3); //prendiamo solo i primi 3 film dell'array

  return (
    <section className="slider-container">
      <Swiper
        modules={[Navigation, Pagination, Autoplay, EffectFade]}
        spaceBetween={0}
        slidesPerView={1}
        navigation
        pagination={{ clickable: true }}
        autoplay={{ 
          delay: 5000, 
          disableOnInteraction: false 
        }}
        effect="fade"
        loop={true}
        className="hero-swiper"
      >
        {featuredMovies.map((movie) => (
          <SwiperSlide key={movie._id}>
            <div 
              className="hero-slide" 
              style={{
                backgroundImage: `url(${movie.backdropImage})`
              }}
            >
              <div className="slide-overlay"></div>
              <div className="hero-content">
                <h2>{movie.title}</h2>
                <p>{movie.description}</p>
                <div className="movie-meta">
                  <span className="movie-year">{movie.year}</span>
                  <span className="movie-duration">{movie.duration}</span>
                  <span className="movie-rating">{movie.rating}</span>
                </div>
                <div className="hero-buttons">
                  <button className="btn-primary">Guarda ora</button>
                  <button className="btn-secondary">Dettagli</button>
                </div>
              </div>
            </div>
          </SwiperSlide>
        ))}
      </Swiper>
    </section>
  );
}

export default Slide;