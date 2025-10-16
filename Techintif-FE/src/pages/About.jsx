import React, { useEffect, useState } from "react";
import axios from "axios";

function About() {
  const [aboutData, setAboutData] = useState(null);
  const [loadingAbout, setLoadingAbout] = useState(true);

  useEffect(() => {
    axios
      .get("http://localhost:8080/about")
      .then((response) => {
        if (response.data && Array.isArray(response.data.data)) {
          const firstAbout = response.data.data[0]; // Ambil data pertama
          setAboutData(firstAbout);
        } else {
          console.error("Format data tidak sesuai:", response.data);
        }
      })
      .catch((error) => {
        console.error("Error fetching about data:", error);
      })
      .finally(() => setLoadingAbout(false));
  }, []);

  const loading =
  loadingAbout;

  if (loading) {
    return (
      <div className="loading-container">
        <div className="spinner"></div>
        <p className="loading-text">Loading...</p>
      </div>
    );
  }

  return (
    <div>
      {/* Hero Section */}
      <div className="about-hero">
        <div className="about-overlay">
          <h1 className="about-title">Tentang Techintif</h1>
          <p className="about-subtitle">Pelajari lebih lanjut tentang perjalanan dan visi kami</p>
        </div>
      </div>

      {/* Mission & Vision */}
      <section id="about" className="home-services pt-lg-0">
        <div className="container">
          <div className="row justify-content-center">
            {/* Mission */}
            <div className="col-lg-6 col-md-6 col-sm-12">
              <div className="box-wrap">
                <div className="box-wrap-grid">
                  <div className="icon">
                    <span className="fa fa-graduation-cap"></span>
                  </div>
                <div className="info">
                    {/* <p>Our</p> */}
                    <h4><a href="#url">Visi</a></h4>
                  </div>
                </div>
                <p className="mt-4">
                  {aboutData.visi}
                </p>
              </div>
            </div>

            {/* Vision */}
            <div className="col-lg-6 col-md-6 col-sm-12 mt-md-0 mt-4">
              <div className="box-wrap">
                <div className="box-wrap-grid">
                  <div className="icon">
                    <span className="fa fa-book"></span>
                  </div>
                  <div className="info">
                    {/* <p>Our</p> */}
                    <h4><a href="#url">Misi</a></h4>
                  </div>
                </div>
                <p className="mt-4 ">
                  {aboutData.misi}
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* About Section */}
      <section className="about-section about-reverse">
        <div className="container">
          <div className="row about-row">
            <div className="col-lg-6 about-image">
              <img
                src={`http://localhost:8080/image_about/${aboutData.image}`}
                alt={aboutData.title}
                className="img-fluid radius-image"
              />
            </div>
            <div className="col-lg-6 about-text">
              <h3 className="title-big">{aboutData.title}</h3>
              <p>{aboutData.content}</p>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}

export default About;
