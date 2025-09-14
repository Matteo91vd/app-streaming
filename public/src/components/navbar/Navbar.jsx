import { useState, useContext } from "react";
import { useNavigate } from "react-router-dom";
import SearchContext from "../../context/SearchContext";
import LoginContext from "../../context/LoginContext";
import "./Navbar.css";

function Navbar () {

    // recupero login context
    const {loginState, setLoginState, setToken, logout} = useContext(LoginContext);

    //recupero gestione search
    const {search, handleSearch} = useContext(SearchContext);

    //gestione routing 
    const navigation = useNavigate();
    const handleHome = () => navigation("/"); //home
    const handleRegister = () => navigation("/register"); //form registrazione
    const handleLogin = () => navigation("/login"); //form accesso account
    

    return(
        <nav>
            <ul className="navbar">
                <li><h1>Movies</h1></li>
                <li onClick={handleHome}>Home</li>
                <li>Store</li>
                <li>Gratis</li>
                <li>Canali</li>
                <li>Esplora</li>
            </ul>
            <div className="search-container">
                <input placeholder="Cerca film" type="text"  value={search} className="search" onChange={() => handleSearch(event)} />
            </div>
            <ul className="panel">
                { !loginState && (
                <>
                    <li className="register" onClick={handleRegister}>Registrati</li>
                    <li className="login" onClick={handleLogin}>Accedi</li> 
                </>
                )}
                { loginState && (
                <>
                    <li className="premium" >Account Premium</li>
                    <li className="logout" onClick={logout}>Disconnettiti</li> 
                </>
                )}
            </ul>
        </nav>
    )
};

export default Navbar;