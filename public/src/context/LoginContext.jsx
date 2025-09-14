import { createContext, useContext, useState } from "react";

const LoginContext = createContext();

const LoginProvider = function({children}) {
   
    const [loginState, setLoginState] = useState(!!localStorage.getItem("token")); // controlla se il token è salvato nel local storage e lo converte in booleano 
    const [token, setToken] = useState(localStorage.getItem("token"));

    const login = (token, userdata) => {      // il param userdata (argomento = result.user) potrebbe servire in futuro per salvare dati utente per ottimizare frontend
        localStorage.setItem("token", token); //aggiorna l'oggetto localStorage settando proprietà (param 1) e valore (param 2)
        setToken(token);
        setLoginState(true);
    };

    const logout = () => {
        localStorage.removeItem("token");
        setToken(null);
        setLoginState(false);
    };

    const value = {loginState, setLoginState, login, logout};

    return (
        <LoginContext.Provider value={value}>
            {children}
        </LoginContext.Provider>
    )
};

export default LoginContext;
export {LoginContext, LoginProvider};