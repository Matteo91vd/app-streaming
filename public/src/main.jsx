import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import App from './App.jsx'
import { MoviesProvider } from './context/MoviesContext.jsx'
import { SearchProvider } from './context/SearchContext.jsx'
import { BrowserRouter } from 'react-router-dom'
import { LoginProvider } from './context/LoginContext.jsx'

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <BrowserRouter>
      <LoginProvider>
        <SearchProvider>
          <MoviesProvider>
            <App />
          </MoviesProvider>
        </SearchProvider>
      </LoginProvider>
    </BrowserRouter>
  </StrictMode>,
)
