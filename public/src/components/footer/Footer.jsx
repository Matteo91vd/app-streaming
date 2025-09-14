import React from "react";
import "./Footer.css";

function Footer() {

    return(
        <footer className="footer-container">
            <div className="footer-content-left">
                <div className="footer-content-sx">
                    <h3>CHI SIAMO</h3>
                    <a href=""><p>Chi siamo</p></a>
                    <a href=""><p>Informativa praivacy</p></a>
                    <a href=""><p>Cookie policy</p></a>
                </div>
                <div className="footer-content-sx">
                    <h3>ASSISTENZA</h3>
                    <a href=""><p>Faq</p></a>
                    <a href=""><p>Pagamenti sicuri</p></a>
                    <a href=""><p>Contattaci</p></a>
                </div>
            </div>
            <div className="footer-content-right">
                <div className="footer-content-dx">
                    <div className="footer-content-dx-socialApp">
                        <h3>SEGUICI</h3>
                        <a href=""><img src="https://img.icons8.com/?size=100&id=118467&format=png&color=FFFFFF" alt="icon-fb" /></a>
                        <a href=""><img src="https://img.icons8.com/?size=100&id=32309&format=png&color=FFFFFF" alt="icon-insta" /></a>
                        <a href=""><img src="https://img.icons8.com/?size=100&id=8808&format=png&color=FFFFFF" alt="icon-linkedin" /></a>
                        <a href=""><img src="https://img.icons8.com/?size=100&id=16318&format=png&color=FFFFFF" alt="icon-github" /></a>
                    </div>
                    <div className="footer-content-dx-socialApp">
                        <h3>APP SMARTPHONE</h3>
                        <a href=""><img src="https://img.icons8.com/?size=100&id=22982&format=png&color=FFFFFF" alt="icon-android" /></a>
                        <a href=""><img src="https://img.icons8.com/?size=100&id=95294&format=png&color=FFFFFF" alt="icon-ios" /></a>
                    </div>
                </div>
                    <div className="footer-content-dx">
                        <h3>PAGAMENTI</h3>
                        <img src="https://img.icons8.com/?size=100&id=992&format=png&color=FFFFFF" alt="icon-pp" />
                        <img src="https://img.icons8.com/?size=100&id=lWv6YCiqqn4t&format=png&color=FFFFFF" alt="icon-visa" />
                        <img src="https://img.icons8.com/?size=100&id=11080&format=png&color=FFFFFF" alt="icon-mc" />
                        <img src="https://img.icons8.com/?size=100&id=11081&format=png&color=FFFFFF" alt="icon-ae" />
                    </div>
                </div>
                <div className="footer-copyright">
                    <p>&copy;Copyright Movies</p>
                </div>
        </footer>
    )    
};

export default Footer;