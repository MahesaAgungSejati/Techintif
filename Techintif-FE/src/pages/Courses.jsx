import React, { useState, useEffect } from "react";
import Axios from "axios";

function Courses() {
  const [projects, setProjects] = useState([]);
  const [categories, setCategories] = useState([{ id: "All", name: "All" }]);
  const [loading, setLoading] = useState(true);
  const [selectedCategory, setSelectedCategory] = useState("All");
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 9;

  // Fetch all categories from API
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
        setLoading(false);
      } catch (error) {
        console.error("Error fetching data:", error);
        setLoading(false);
      }
    };
  
    fetchData();
  }, []);
  
  

  const filterProjectsByCategory = (project) => {
    return selectedCategory === "All" || project.category_id == selectedCategory;
  };

  const filteredProjects = projects.filter(filterProjectsByCategory);
  const totalPages = Math.ceil(filteredProjects.length / itemsPerPage);
  const indexOfLastItem = currentPage * itemsPerPage;
  const indexOfFirstItem = indexOfLastItem - itemsPerPage;
  const currentProjects = filteredProjects.slice(indexOfFirstItem, indexOfLastItem);

  if (loading) {
    return (
      <div className="loading-container">
        <div className="spinner"></div>
        <p className="loading-text">Loading Project...</p>
      </div>
    );
  }
  

  return (
    <div>
      {/* Hero Section */}
      <section className="courses-hero">
        <div className="hero-overlay">
          <h1 className="hero-title">Portofolio Produk</h1>
          <p className="news-subtitle-page">Jelajahi portofolio kami untuk melihat bagaimana kami dapat membantu bisnis Anda</p>
        </div>
      </section>

      <section className="w3l-courses">
        <div className="blog pb-5" id="courses">
          <div className="container py-lg-5 py-md-4 py-2">

            {/* Filter Buttons */}
            <div className="portfolio-dev-filters">
              {categories.map(({ id, name }) => (
                <button
                  key={id}
                  className={`portfolio-filter-dev-button ${selectedCategory == id ? "active" : ""}`}
                  onClick={() => {
                    setSelectedCategory(id);
                    setCurrentPage(1);
                  }}
                >
                  {name}
                </button>
              ))}
            </div>

            {/* Project List */}
            <div className="row">
              {currentProjects.map((project) => (
                <div className="col-lg-4 col-md-6 item" key={project.project_id}>
                  <div className="card">
                    <div className="card-header p-0 position-relative">
                      <a href={project.link} target="_blank" rel="noopener noreferrer">
                        <img
                          className="card-img-bottom d-block"
                          src={`http://localhost:8080/image_projects/${project.image}`}
                          alt="Card cap"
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
                  </div>
                </div>
              ))}
            </div>

            {/* Pagination */}
            <div className="pagination-container">
              <button
                className={`pagination-button ${currentPage === 1 ? "disabled" : ""}`}
                disabled={currentPage === 1}
                onClick={() => setCurrentPage(currentPage - 1)}
              >
                &#10094;
              </button>

              {Array.from({ length: totalPages }, (_, index) => (
                <button
                  key={index + 1}
                  className={`pagination-button ${currentPage === index + 1 ? "active" : ""}`}
                  onClick={() => setCurrentPage(index + 1)}
                >
                  {index + 1}
                </button>
              ))}

              <button
                className={`pagination-button ${currentPage === totalPages ? "disabled" : ""}`}
                disabled={currentPage === totalPages}
                onClick={() => setCurrentPage(currentPage + 1)}
              >
                &#10095;
              </button>
            </div>

          </div>
        </div>
      </section>
    </div>
  );
}

export default Courses;
