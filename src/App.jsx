import React from 'react';
import { BrowserRouter, Routes, Route } from "react-router-dom";
import './App.css'
import AccueilPublic from "./AccueilPublic.jsx";

import ListeGuide from "./ListeGuide.jsx";
import Login from "./Login.jsx";
/*import ProfilGuide from "./ProfilGuide.jsx";
import Registre from "./Registre.jsx";
import Reservation from "./Reservation.jsx";
*/


function App() {
  

  return (
   <>
   
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<AccueilPublic />} />
        <Route path="/login" element={<Login />} />
        <Route path="/ListeGuide" element={<ListeGuide />} />
      </Routes>
      
   <ListeGuide />
   <Login/>

      
   
    </BrowserRouter>
  
     
        
        
         
    
   </>
  )
}

export default App
