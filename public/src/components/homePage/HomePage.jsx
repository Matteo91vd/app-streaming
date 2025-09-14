import { Routes, Route } from "react-router-dom";
import Navbar from "../navbar/Navbar"
import Slide from "../slide/Slide";
import Categories from "../categories/Categories";
import CategoriesSlick from "../categories2.0/CategoriesSlick";
import Footer from "../footer/Footer";
import CardFilmPreview from "../cardFilmPreview/CardFilmPreview";
import RegisterForm from "../RegisterForm/RegisterForm";
import LoginForm from "../loginForm/LoginForm";
import SearchFilm from "../searchFilm/searchFilm";


function HomePage() {

    return(
        <>
            <Navbar/>
                <Routes>
                    <Route index element={
                        <>
                        <Slide/>
                        <Categories/>
                        <CategoriesSlick category="horror" />
                        <CategoriesSlick category="drama" />
                        <CategoriesSlick category="animation" />
                        <CategoriesSlick category="sci-fi" />
                        </>
                    }/>
                    <Route path="search" element= {<SearchFilm />} />
                    <Route path="movie/:slug" element={<CardFilmPreview />} />
                    <Route path="register" element={<RegisterForm />} />
                    <Route path="login" element={<LoginForm/>} />
                </Routes>
            <Footer/>
        </>
    )
};

export default HomePage;