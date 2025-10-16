import React, { useEffect, useState } from "react";
import '@fortawesome/fontawesome-free/css/all.min.css';
import axios from "axios";

function Footer() {
  const [footerLogo, setFooterLogo] = useState("");
  const baseImageUrl = "http://localhost:8080/image_top_logo/";

  useEffect(() => {
    axios
      .get("http://localhost:8080/api/top_logo")
      .then((response) => {
        if (response.data && Array.isArray(response.data.data)) {
          const logo2 = response.data.data.find(
            (item) => item.top_logo_id === "2"
          );
          if (logo2) setFooterLogo(baseImageUrl + logo2.image);
        }
      })
      .catch((error) => {
        console.error("Error fetching footer logo:", error);
      });
  }, []);

  function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
  }

  return (
    <div>
      {/* footer */}
      <section className="w3l-footer-29-main">
        <div className="footer-29 py-5">
          <div className="container py-md-4">
            <div className="row footer-top-29">
              <div className="col-lg-4 col-md-6 col-sm-7 footer-list-29 footer-1 pr-lg-5">
                <h6 className="footer-title-29">Contact Info </h6>
                <p>
                  Jl. Imam Bonjol, Sumbersoko, Pandean, Kec. Mejayan, Kabupaten
                  Madiun, Jawa Timur 63153
                </p>
                <p className="my-2">Phone : +62 856-0423-6501</p>
                <p>d3tifpsdku@gmail.com</p>
                <div className="main-social-footer-29 mt-4">
                  <a
                    href="https://youtube.com/@tifpsdku-unsmadiun?si=A86w_wX3N4V2POAS"
                    className="facebook"
                    target="_blank"
                    rel="noreferrer"
                  >
                    <i className="fa-brands fa-youtube"></i>
                  </a>
                  <a
                    href="https://www.tiktok.com/@tif_unsmadiun?is_from_webapp=1&sender_device=pc"
                    className="twitter"
                    target="_blank"
                    rel="noreferrer"
                  >
                    <i className="fa-brands fa-tiktok"></i>
                  </a>
                  <a
                    href="https://www.instagram.com/tif_unsmadiun/"
                    className="instagram"
                    target="_blank"
                    rel="noreferrer"
                  >
                    <i className="fa-brands fa-instagram"></i>
                  </a>
                </div>
                </div>

              <div className="col-lg-3 col-md-6 col-sm-5 col-6 footer-list-29 footer-2 mt-sm-0 mt-5">
                <ul>
                  <h6 className="footer-title-29">About Us</h6>
                  <li>
                    <a href="/news">Berita</a>
                  </li>
                  <li>
                    <a href="/project">Produk Digital</a>
                  </li>
                  <li>
                    <a href="/contact">Contact</a>
                  </li>
                </ul>
              </div>

              <div className="col-lg-2 col-md-6 col-sm-5 col-6 footer-list-29 footer-3 mt-lg-0 mt-5">
                <h6 className="footer-title-29">Programs</h6>
                <ul>
                  <li>
                    <a href="/contact">Support & Help</a>
                  </li>
                </ul>
              </div>

              <div className="col-lg-3 col-md-6 col-sm-7 footer-list-29 footer-4 mt-lg-0 mt-5">
                <h6 className="footer-title-29">Support</h6>
                <a href="#playstore">
                  {footerLogo && (
                    <img
                      src={footerLogo}
                      className="img-responsive"
                      alt="Footer Logo"
                    />
                  )}
                </a>
              </div>
            </div>
          </div>
        </div>

        {/* copyright */}
        <section className="w3l-copyright text-center">
          <div className="container">
            <p className="copy-footer-29">
              © 2025 Website Techintif. All rights reserved. Design by{" "}
              <a
                rel="noreferrer"
                href="https://www.instagram.com/tif_unsmadiun/"
                target="_blank"
              >
                tifpsdku
              </a>
            </p>
          </div>

          {/* move top */}
          <button onClick={topFunction} id="movetop" title="Go to top">
            &#10548;
          </button>
        </section>
      </section>
    </div>
  );
}

export default Footer;
