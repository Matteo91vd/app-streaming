import { Routes, Route } from "react-router-dom";
import HomePage from "./components/HomePage/HomePage";
import PlayerFilm from "./components/playFilm/PlayerFilm";


function App() {

  return (
    <Routes>
      <Route path="/player/:slug" element={<PlayerFilm />} />
      <Route path="*" element={<HomePage />} />
    </Routes>
  )
};

export default App;
