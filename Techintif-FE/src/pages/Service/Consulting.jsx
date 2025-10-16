import React, { useState, useEffect } from "react";
import { useNavigate } from "react-router-dom"; // Import untuk navigasi
import "./../../pages/Service/Consulting.css";
import Axios from "axios"; 

const ConsultingService = () => {
  const [services, setServices] = useState([]);
  const [selectedService, setSelectedService] = useState(null);
  const [logos, setLogos] = useState([]); 
  const [projects, setProjects] = useState([]); 
  const navigate = useNavigate(); 
  const [loadingConsulting, setLoadingConsulting] = useState(true);
  const [loadingProjects, setLoadingProjects] = useState(true);
  const [loadingLogos, setLoadingLogos] = useState(true);


  useEffect(() => {
    // Fetch services
    fetch("http://localhost:8080/service")
      .then((res) => res.json())
      .then((data) => {
        if (data.status && Array.isArray(data.data)) {
          // Urutkan berdasarkan service_id dari yang terbaru
          const sortedServices = data.data.sort(
            (a, b) => new Date(b.created_at) - new Date(a.created_at)
          );
          setServices(sortedServices);
          setSelectedService(sortedServices[0]); // Pilih otomatis yang paling baru
        } else {
          console.error("Unexpected API response:", data);
          setServices([]);
        }
      })
      .catch((err) => console.error("Fetch error:", err))
      .finally(() => setLoadingConsulting(false));
  

    // Fetch logos
    fetch("http://localhost:8080/logo")
      .then((res) => res.json())
      .then((data) => {
        if (Array.isArray(data)) {
          setLogos(data);
        }
      })
      .catch((err) => console.error("Fetch error (logos):", err))
      .finally(() => setLoadingLogos(false));

    // Fetch projects (hanya kategori Consulting)
  
      // Fetch projects (hanya kategori Consulting)
      Axios.get("http://localhost:8080/projects")
        .then((response) => {
          console.log("Projects Data:", response.data); // Debugging
    
          const consultingProjects = response.data
            .filter((project) => Number(project.category_id) === 7) // Pastikan category_id bertipe number
            .sort((a, b) => b.project_id - a.project_id);
    
          console.log("Filtered Consulting Projects:", consultingProjects); // Debugging
    
          setProjects(consultingProjects);
          setLoadingProjects(false);
        })
        .catch((error) => {
          console.error("Error fetching projects:", error);
        });
    }, []);    

  // Fungsi untuk tombol WhatsApp
  const handleWhatsAppClick = () => {
    window.open("https://wa.me/6285604236501", "_blank");
  };

  const isLoadingAll =
  loadingProjects ||
  loadingLogos ||
  loadingConsulting;

if (isLoadingAll) {
  return (
    <div className="loading-container">
      <div className="spinner"></div>
      <p className="loading-text">Loading Content...</p>
    </div>
  );
}


  return (
    <div className="service-wrapper">
      {/* Hero Section */}
      <div className="service-hero">
        <div className="service-overlay">
          <h1 className="service-title-page">Layanan Konsultasi IT</h1>
          <p className="service-subtitle-page">Dapatkan bimbingan ahli dalam setiap langkah perjalanan teknologi Anda. Layanan konsultasi IT kami memberikan dukungan yang
            <br />Anda butuhkan untuk membuat keputusan yang tepat dan mencapai hasil yang optimal.</p>
        </div>
      </div>

      {/* Service Section */}
      <div className="service-container">
        <h2 className="service-section-title">
          Program Konsultasi Teknologi Informasi dan IT Master Plan
        </h2>

        <div className="service-content-wrapper">
          {/* Sidebar dengan Scroll */}
          <div className="service-sidebar">
              <div className="service-list">
                {services.map((service) => (
                  <button
                    key={service.service_id}
                    className={`service-title ${
                      selectedService?.service_id === service.service_id ? "active" : ""
                    }`}
                    onClick={() => setSelectedService(service)}
                  >
                    {service.title}
                  </button>
                ))}
              </div>
          </div>

          {/* Content */}
          <div className="service-content">
            {selectedService ? (
              <>
                <h2 className="service-content-title">{selectedService.title}</h2>
                <hr />
                <div
                  className="service-description"
                  dangerouslySetInnerHTML={{ __html: selectedService.content || "" }}
                ></div>

                {/* Tombol di bawah service */}
                <div className="service-buttons">
                  <button className="btn-schedule" onClick={() => navigate("/contact")}>
                    Jadwalkan Meeting
                  </button>
                  <button className="btn-whatsapp" onClick={handleWhatsAppClick}>
                    WhatsApp Kami
                  </button>
                </div>
              </>
            ) : (
              <p>Pilih layanan untuk melihat detail</p>
            )}
          </div>
        </div>
      </div>

      {/* LOGO SECTION (Full Width) */}
      <section className="logo-section">
        <div className="logo-container">
          <h3 className="logo-title">Mitra Strategis dalam Kolaborasi Inovasi</h3>
          <p className="logo-description">
          Bersama mitra-mitra terpercaya, kami membangun sinergi untuk mendorong inovasi dan menciptakan  
          <br />solusi teknologi yang berdampak positif pada perkembangan teknologi.
          </p>

          {/* Logo List */}
          <div className="company-logos">
          <div className="logos-slide">
              {/* Dua set logo agar animasi seamless */}
              {[...logos, ...logos].map((logo, index) => (
                <div className="logo-item" key={index}>
                  <img
                    src={`http://localhost:8080/image_logo/${logo.image}`}
                    alt="Logo"
                    className="img-fluid"
                  />
                </div>
            ))}
            </div>
          </div>
        </div>
      </section>


   {/* PORTFOLIO SECTION */}
<section className="portfolio-section">
  <div className="portfolio-container">
    <h2 className="portfolio-title">Portofolio Konsultasi</h2>

    {/* Project Cards */}
    <div className="portfolio-grid">
      {projects.length > 0 ? (
        projects.slice(0, 8).map((project) => (
          <div className="portfolio-card" key={project.project_id}>
            <img
              src={`http://localhost:8080/image_projects/${project.image}`}
              alt={project.title}
              className="portfolio-image"
            />
            <div className="portfolio-content">
              <h3 className="portfolio-project-title">{project.title}</h3>
              <p className="portfolio-description">{project.description}</p>
            </div>
          </div>
        ))
      ) : (
        <p className="portfolio-empty">Belum ada proyek dalam kategori Consulting.</p>
      )}
    </div>

    {/* View More Projects */}
    <div className="mt-5 text-more">
      <p className="pt-md-10 sample text-center" style={{ fontSize: "17px" }}>
      Jelajahi lebih banyak produk inovatif kami dan temukan inspirasi baru serta solusi untuk bisnis anda.
      </p>
      <div className="text-center">
        <button className="btn-project" onClick={() => navigate("/project")}>
          Lihat Semua Produk
          <span className="fa fa-long-arrow-right" style={{ color: "white" }}></span>
        </button>
      </div>
    </div>
  </div>
</section>

    </div>
  );
};

export default ConsultingService;