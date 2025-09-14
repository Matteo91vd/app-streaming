import "./LoginForm.css";
import { useState, useContext } from "react";
import axios from "axios";
import LoginContext from "../../context/LoginContext";


function LoginForm() {

    // recupero funzione login dal context (per memorizzare l'accesso utente)
    const {login} = useContext(LoginContext);

    // gestione form login
    const [ form, setForm ] = useState({email: "", password: ""});

    const handleChangevalue = (e) => {
        const {name, value} = e.target;
        setForm(prev => ({...prev, [name]: value}));
    };

    // chiamata fetch/axios per inviare dati al server
    const handleSubmit = async (e) => {
        e.preventDefault();

        try {
            const response = await fetch("/api/login", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(form)
            });

            const result = await response.json();

            if (response.ok) {
                // Salva il token
                // localStorage.setItem("token", result.token); //NON PIù NECESSARIO, VIENE SETTATO NELLA FN LOGIN

                // Reset campi form
                setForm({email: "", password: ""});

                // chiama la funzione login
                login(result.token, result.user);
            }
            else {
                alert(result.message || "Credenziali invalide");
            };

        } catch (error) {
            console.error(`Errore nel login: ${error.message}`);
        }
    };

    // con axios
    // const handleSubmit = async (e) => {
    //     e.preventDefault();
    //     try {
    //         const response = await axios.post("/api/login");
    //         const result = response.data;

    //         setForm({email: "", password: ""});
    //     } catch (error) {
    //         console.error(`Errore nel login: ${error.message}`);
    //     };
    // };
    
    return(
        <section className="login-form-container">
            <form className="form-login" onSubmit={handleSubmit}>
                <div className="content1">
                    <h2>Accedi al tuo account</h2>
                </div>
                <div className="content2">
                    <button className="goo"><img src="https://img.icons8.com/?size=100&id=V5cGWnc9R4xj&format=png&color=000000" alt="icon-google" />Accedi con Google</button>
                    <button className="fb"><img src="https://img.icons8.com/?size=100&id=118467&format=png&color=FFFFFF" alt="icon-fb" />Accedi con Facebook</button>
                </div>
                <div className="content3">
                    <label htmlFor="email">Email</label>
                    <input id="email" type="email" name="email" value={form.email} onChange={handleChangevalue}/>
                    <label htmlFor="pass">Password</label>
                    <input id="pass" type="password" name="password" value={form.password} onChange={handleChangevalue}/>
                </div>
                <div className="content6"> 
                    <button type="submit">Accedi</button>
                    <span>Recupera la tua password</span>
                </div>
            </form>
        </section>
    )
};

export default LoginForm;

//regole css in parte sfruttate da RegisterForm
