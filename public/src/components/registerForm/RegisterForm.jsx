import "./RegisterForm.css";
import { useState } from "react";
import axios from "axios";


function RegisterForm() {

    // gestione campi form registrazione
    const [form, setForm] = useState({nome: "", cognome: "", email: "", password: "", privacy: false});

    const handleChangevalue = (e) => {
        const {name, value, type, checked} = e.target;

        setForm(prev => ({...prev,
            [name]: type === "checkbox" ? checked : value}));
    };

    // chiamata fetch e axios per passare dati form a backend
    // CON FETCH
    // const handleRegister = async (e) => {  
    //     e.preventDefault();

    //     try {
    //         const response = await fetch("/api/register", {
    //             method: "POST",
    //             head: {"Content-Type": "application/json"},
    //             body: JSON.stringify(form)
    //         });

    //         const result = await response.json();

    //         if (response.ok) {
    //             // reset campi form
    //             setForm({nome: "", cognome: "", email: "", password: "", privacy: false});
    //         };

    //     } catch (error) {
    //         console.error(`Errore nella registrazione: ${error.message}`);
    //     };
    // };

    // CON AXIOS 
        const handleRegister = async (e) => {
            e.preventDefault();

            try {
                const response = await axios.post("/api/register", form);
                const result = response.data;

                // reset campi form
                setForm({nome: "", cognome: "", email: "", password: "", privacy: false});

            } catch (error) {
                console.error(`Errore nella registrazione: ${error.message}`);
            };
        };


    return(
        <section className="register-form-container">
            <form className="form-register" onSubmit={handleRegister}>
                <div className="content1">
                    <h2>Crea un account</h2>
                    <p>Hai già un account, <span>accedi</span></p>
                </div>
                <div className="content2">
                    <button className="goo"><img src="https://img.icons8.com/?size=100&id=V5cGWnc9R4xj&format=png&color=000000" alt="icon-google" />Registrati con Google</button>
                    <button className="fb"><img src="https://img.icons8.com/?size=100&id=118467&format=png&color=FFFFFF" alt="icon-fb" />Registrati con Facebook</button>
                </div>
                <div className="content3">
                    <label htmlFor="name">Nome</label>
                    <input id="name" type="text"  name="nome" required value={form.nome} onChange={handleChangevalue}/>
                    <label htmlFor="lastname">Cognome</label>
                    <input id="lastname" type="text" name="cognome" required value={form.cognome} onChange={handleChangevalue}/>
                </div>
                <div className="content4">
                    <label htmlFor="email">Email</label>
                    <input id="email" type="email" name="email" required value={form.email} onChange={handleChangevalue}/>
                    <label htmlFor="pass">Password</label>
                    <input id="pass" type="password" name="password" required value={form.password} onChange={handleChangevalue}/>
                </div>
                <div className="content5">
                    <p>Dichiaro di essere maggiorenne, residente in Italia e che i dati immessi sono reali e corrispondenti alla mia identità.</p>
                    <p>Proseguendo accetti le Condizioni Generali di Contratto e l'Informativa sulla Privacy</p>
                    <label><input type="checkbox" name="privacy" required checked={form.privacy} onChange={handleChangevalue}/>Accetto</label>
                </div>
                <div className="content6">
                    <button type="submit">Registrati</button>
                </div>
            </form>
        </section>
    )
};

export default RegisterForm;