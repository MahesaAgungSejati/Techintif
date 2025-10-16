import { BrowserRouter, Routes, Route } from "react-router-dom";
import About from "./pages/About";
import Contact from "./pages/Contact";
import Courses from "./pages/Courses";
import Home from "./pages/Home";
import News from "./pages/News";
import NewsContent from "./pages/NewsContent";
import Consulting from "./pages/Service/Consulting";
import Development from "./pages/Service/Development";
import Header from "./components/Header";
import Footer from "./components/Footer";
// import Chatbot from "./components/Chatbot";
import ChatPopUp from "./components/ChatPopUp";

import "./App.css";

function App() {
  return (
    <BrowserRouter>  {/* ✅ BrowserRouter membungkus seluruh aplikasi */}
      <Header />
      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/project" element={<Courses />} />
        <Route path="/contact" element={<Contact />} />
        <Route path="/service/consulting" element={<Consulting />} />
        <Route path="/service/development" element={<Development />} />
        <Route path="/about" element={<About />} />
        <Route path="/news" element={<News />} />
        <Route path="/news-content/:id" element={<NewsContent />} />
      </Routes>
      <Footer />
      <ChatPopUp />
      {/* <Chatbot /> */}
    </BrowserRouter>
  );
}

export default App;
