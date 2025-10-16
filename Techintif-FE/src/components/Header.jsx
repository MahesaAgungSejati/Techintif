import React, { useState, useEffect } from "react";
import { Link } from "react-router-dom";
import axios from "axios";
import { FaChevronDown, FaChevronUp } from "react-icons/fa";

function Header() {
  const [isOpen, setIsOpen] = useState(false);
  const [menuOpen, setMenuOpen] = useState(false);
  const [logoScrolled, setLogoScrolled] = useState("");

  const baseImageUrl = "http://localhost:8080/image_top_logo/";

  useEffect(() => {
    axios
      .get("http://localhost:8080/api/top_logo")
      .then((response) => {
        if (response.data && Array.isArray(response.data.data)) {
          const logo2 = response.data.data.find(
            (item) => item.top_logo_id === "2"
          );
          if (logo2) setLogoScrolled(baseImageUrl + logo2.image);
        }
      })
      .catch((error) => {
        console.error("Error fetching logo data:", error);
      });
  }, []);

  return (
    <header className="custom-header">
      <div className="container">
        <nav className="navbar">
          <div className="navbar-left">
            <Link to="/" className="navbar-logo">
              {logoScrolled && (
                <img
                  src={logoScrolled}
                  alt="Logo"
                  className="navbar-logo-img"
                />
              )}
            </Link>
          </div>

          <div className="navbar-right">
            <button
              className="navbar-toggler"
              onClick={() => setMenuOpen(!menuOpen)}
            >
              ☰
            </button>

            <div className={`navbar-menu ${menuOpen ? "active" : ""}`}>
              <ul className="navbar-nav">
                <li>
                  <Link to="/" className="nav-link">
                    Beranda
                  </Link>
                </li>
                <li>
                  <Link to="/news" className="nav-link">
                    Berita
                  </Link>
                </li>
                <li>
                  <Link to="/project" className="nav-link">
                    Produk Digital
                  </Link>
                </li>
                <li
                  className="dropdown"
                  onClick={() => setIsOpen(true)}
                  onMouseLeave={() => setIsOpen(false)}
                >
                  <span className="nav-link dropdown-toggle">
                    Layanan {isOpen ? <FaChevronUp /> : <FaChevronDown />}
                  </span>
                  <div className={`dropdown-menu ${isOpen ? "show" : ""}`}>
                    <Link to="/service/consulting" className="dropdown-item">
                      Layanan Konsultasi IT
                    </Link>
                    <Link to="/service/development" className="dropdown-item">
                      Layanan Software Development
                    </Link>
                  </div>
                </li>
                <li>
                  <Link to="/about" className="nav-link">
                    Tentang Kami
                  </Link>
                </li>
                <li>
                  <Link to="/contact" className="nav-link">
                    Contact
                  </Link>
                </li>
              </ul>
            </div>
          </div>

          <div className="navbar-right"></div>
        </nav>
      </div>
    </header>
  );
}

export default Header;
