import React, {useContext, createContext, useEffect, useState} from "react";

const MoviesContext = createContext();

function MoviesProvider({children}) {

  const [movies, setMovies] = useState([]);

  useEffect(() => {
    fetchMovies();
  }, []);

  const fetchMovies = async () => {

    try {
      const response = await fetch("/api/films");
      const data = await response.json();
      setMovies(data);

    } catch (error) {
      console.log(`Errore nel database: ${error.message}`);
    };
  };
  
    const value = {movies};

    return(
        <MoviesContext.Provider value={value}>
            {children}
        </MoviesContext.Provider>
    )
}

export default MoviesContext;
export { MoviesContext, MoviesProvider };