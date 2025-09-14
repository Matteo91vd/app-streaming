import { useState, useEffect, createContext } from "react";
import { useNavigate, useSearchParams } from "react-router-dom";

const SearchContext = createContext();

function SearchProvider({children}) {
    
    const navigate = useNavigate();
    const [searchParams, setSearchParams] = useSearchParams();

    const [search, setSearch] = useState(searchParams.get("q") || "");
     // Sincronizza lo stato con la query string quando cambia l'URL
    useEffect(() => {
        const queryValue = searchParams.get('q') || '';
        setSearch(queryValue);
    }, [searchParams]);

    //gestione ricerca film con routing 
    const handleSearch = (ev) => {
        const newValue = ev.target.value;
        setSearch(newValue);
        
        if (!newValue.trim()) {
            // Se vuoto, rimuovi query string e vai alla home
            setSearchParams({});
            navigate('/');
        } else {
            // Aggiorna query string e vai alla pagina ricerca
            navigate(`/search?q=${encodeURIComponent(newValue)}`); //encodeURIComponent funzione nativa js per codifica caratteri speciali per uso sicuro negli URL
        }
    };

    const valueContext = {search, setSearch, handleSearch, searchParams};

    return (
        <SearchContext.Provider value={valueContext}>
            {children}
        </SearchContext.Provider>
        );
};

export default SearchContext;
export {SearchContext, SearchProvider};