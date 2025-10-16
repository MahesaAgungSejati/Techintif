import React, { useState, useEffect, useRef } from "react";
import { motion, useInView } from "framer-motion";
import { useNavigate } from "react-router-dom";
import Axios from "axios";
import "./../Service/Development.css";


const AnimatedSection = ({ children }) => {
    const ref = useRef(null);
    const isInView = useInView(ref, { once: true, margin: "-100px" });
  
    return (
      <motion.section
        ref={ref}
        initial={{ opacity: 0, y: 50 }}
        animate={isInView ? { opacity: 1, y: 0 } : {}}
        transition={{ duration: 0.6 }}
      >
        {children}
      </motion.section>
    );

    
  };

  const Development = () => {
    const [services, setServices] = useState([]);
    const [segments, setSegments] = useState([]);
    const [frameworks, setFrameworks] = useState([]);
    const [projects, setProjects] = useState([]);
    const navigate = useNavigate();
    const [categories, setCategories] = useState([{ id: "All", name: "All" }]);
    const [loading, setLoading] = useState(true);
    const [selectedCategory, setSelectedCategory] = useState("All");

    const [loadingBusinessLogo, setLoadingBusinessLogo] = useState(true);
    const [loadingProjects, setLoadingProjects] = useState(true);
    const [loadingServiceLogo, setLoadingServiceLogo] = useState(true);
    const [loadingFrameworkLogo, setLoadingFrameworkLogo] = useState(true);

      useEffect(() => {
        const fetchData = async () => {
          try {
            const [projectsRes, categoriesRes] = await Promise.all([
              Axios.get("http://localhost:8080/projects"),
              Axios.get("http://localhost:8080/categories/")
            ]);
      
            const apiCategories = categoriesRes.data.data.map((category) => ({
              id: category.category_id,
              name: category.name,
            }));
      
            const sortedProjects = projectsRes.data.sort((a, b) => b.project_id - a.project_id);
      
            const mergedProjects = sortedProjects.map((project) => {
              const category = apiCategories.find((cat) => cat.id == project.category_id);
              return {
                ...project,
                category_name: category ? category.name : "Kategori Tidak Diketahui",
              };
            });
      
            setCategories([{ id: "All", name: "All" }, ...apiCategories]);
            setProjects(mergedProjects);
            setLoadingProjects(false);
          } catch (error) {
            console.error("Error fetching data:", error);
            setLoadingProjects(false);
          }
        };
      
        fetchData();
      }, []);
      
      
    
      const filterProjectsByCategory = (project) => {
        return selectedCategory === "All" || project.category_id == selectedCategory;
      };
    
      const filteredProjects = projects.filter(filterProjectsByCategory);
      

      useEffect(() => {
        fetchData();
      }, []);
    
      const fetchData = async () => {
        try {
          const [serviceRes, segmentRes, frameworkRes] = await Promise.all([
            Axios.get("http://localhost:8080/api/service_logo"),
            Axios.get("http://localhost:8080/api/business_logo"),
            Axios.get("http://localhost:8080/api/framework_logo"),
          ]);
      
          const serviceData = serviceRes.data.data.map((item) => ({
            image: `http://localhost:8080/image_service_logo/${item.image}`,
            title: item.title, // karena tidak ada nama service, pakai nama file sebagai placeholder
            description: item.description,   // kosongkan kalau tidak tersedia
          }));
      
          const segmentData = segmentRes.data.data.map((item) => ({
            image: `http://localhost:8080/image_business_logo/${item.image}`,
            title: item.title, // sama, pakai nama file
          }));
      
          const frameworkData = frameworkRes.data.data.map((item) => ({
            image: `http://localhost:8080/image_framework_logo/${item.image}`,
            title: item.image, // sama juga
          }));
      
          setServices(serviceData);
          setSegments(segmentData);
          setFrameworks(frameworkData);

          setLoadingServiceLogo(false);
          setLoadingBusinessLogo(false);
          setLoadingFrameworkLogo(false);
        } catch (error) {
          console.error("Gagal mengambil data:", error);
        }
      };

      const isLoadingAll =
      loadingProjects ||
      loadingServiceLogo ||
      loadingBusinessLogo ||
      loadingFrameworkLogo;

    if (isLoadingAll) {
      return (
        <div className="loading-container">
          <div className="spinner"></div>
          <p className="loading-text">Loading content...</p>
        </div>
      );
    }
      
    
  return (
    <div>
      {/* Hero Section */}
      <section className="development-hero">
        <div className="development-overlay">
          <h1 className="development-title-page">Layanan Software Development</h1>
          <p className="development-subtitle-page">
          Kami mengembangkan solusi perangkat lunak yang disesuaikan untuk memenuhi kebutuhan unik bisnis Anda. Tim pengembang kami akan 
          <br />menciptakan perangkat lunak inovatif yang membantu Anda mencapai tujuan bisnis Anda.
          </p>
        </div>
      </section>

      {/* Services Section */}
      <AnimatedSection>
        <div className="development-container">
          <h2 className="development-title">
            Berdedikasi Membangun Digitalisasi Bisnis Melalui Layanan <br />
            Software Development di Segala Lini Industri
          </h2>
          <div className="development-grid">
            {services.map((service, index) => (
              <motion.div
                className="development-card"
                key={index}
                initial={{ opacity: 0, y: 30 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ delay: index * 0.1, duration: 0.5 }}
              >
                <img src={service.image} alt={service.title} className="development-icon" />
                <h3>{service.title}</h3>
                <p>{service.description}</p>
              </motion.div>
            ))}
          </div>
        </div>
      </AnimatedSection>

      {/* Segment Section */}
      <AnimatedSection>
        <div className="segment-container">
          <h2 className="segment-title">Melayani Segala Segmentasi Bisnis</h2>
          <div className="segment-grid">
            {segments.map((segment, index) => (
              <motion.div
                className="segment-card"
                key={index}
                initial={{ opacity: 0, y: 30 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ delay: index * 0.1, duration: 0.5 }}
              >
                <img src={segment.image} alt={segment.title} className="segment-icon" />
                <p className="segment-text">{segment.title}</p>
              </motion.div>
            ))}
          </div>
        </div>
      </AnimatedSection>

       {/* Framework & Database Section */}
       <AnimatedSection>
        <div className="framework-container">
          <h2 className="framework-title">Framework & Database</h2>
          <div className="framework-grid">
            {frameworks.map((framework, index) => (
              <motion.div
                className="framework-card"
                key={index}
                initial={{ opacity: 0, y: 30 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ delay: index * 0.1, duration: 0.5 }}
              >
                <img src={framework.image} alt={framework.title} className="framework-icon" />
              </motion.div>
            ))}
          </div>
        </div>
      </AnimatedSection>

     {/* Portfolio Section */}
     <AnimatedSection>
     <section className="w3l-courses">
      <div className="blog pb-5" id="courses">
        <div className="container py-lg-5 py-md-4 py-2">
          <h3 className="title-big text-center mb-9" style={{ color: "#001233", fontWeight: "500", fontSize: "35px" }}>
          Portofolio Produk
          </h3>
          <p className="mb-sm-4 mt-3 sample text-center" style={{ color: "#001233", fontSize: "17px" }}>
          Dengan pengalaman luas di berbagai sektor industri, kami telah berhasil mengembangkan solusi perangkat lunak yang inovatif dan efektif. 
          <br />Jelajahi portofolio kami untuk melihat bagaimana kami dapat membantu bisnis Anda.
          </p>

           {/* Filter Buttons */}
           <div className="portfolio-dev-filters">
              {categories.map(({ id, name }) => (
                <button
                  key={id}
                  className={`portfolio-filter-dev-button ${selectedCategory == id ? "active" : ""}`}
                  onClick={() => {
                    setSelectedCategory(id);
                  }}
                >
                  {name}
                </button>
              ))}
            </div>

          {/* Portfolio Grid */}
          <div className="row">
            {filteredProjects.slice(0, 3).map((project) => (
              <div className="col-lg-4 col-md-6 item" key={project.project_id}>
                <motion.div
                  className="card"
                  initial={{ opacity: 0, y: 30 }}
                  animate={{ opacity: 1, y: 0 }}
                  transition={{ duration: 0.5 }}
                >
                  <div className="card-header p-0 position-relative">
                    <a href={project.link} target="_blank" rel="noopener noreferrer">
                      <img 
                        className="card-img-bottom d-block"
                        src={`http://localhost:8080/image_projects/${project.image}`} 
                        alt={project.title}
                      />
                    </a>
                  </div>
                  <div className="card-body course-details">
                    <p className="text-muted-categories">{project.category_name}</p>

                      <a
                        href={project.link}
                        target="_blank"
                        rel="noopener noreferrer"
                        style={{ textDecoration: "none", color: "#343a40", fontSize: "18px", fontWeight: "600" }}
                      >
                        {project.title}
                      </a>
                      <div className="course-meta mt-2">
                        <div className="meta-item course-lesson">
                          <span className="meta-value" title={project.description}>
                            {project.description.length > 30 ? project.description.substring(0, 30) + "..." : project.description}
                          </span>
                      </div>
                    </div>
                  </div>
                </motion.div>
              </div>
            ))}
          </div>

          {/* View More Projects */}
          <div className=" text-more">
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
      </div>
    </section>
    </AnimatedSection>
    </div>
  );
};

export default Development;
