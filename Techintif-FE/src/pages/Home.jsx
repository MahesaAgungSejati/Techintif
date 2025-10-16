import React, { useState, useRef, useEffect } from "react";
import { useNavigate } from "react-router-dom";
import axios from "axios";
import { Link } from 'react-router-dom';
import "owl.carousel/dist/assets/owl.carousel.css";
import "owl.carousel/dist/assets/owl.theme.default.css";
import { Swiper, SwiperSlide } from 'swiper/react';
import { Navigation, Autoplay } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import OwlCarousel from "react-owl-carousel";

function Home() {
  const [news, setNews] = useState([]);
  const [projects, setProjects] = useState([]);
  const [slides, setSlides] = useState([]);
  const [pricingPlans, setPricingPlans] = useState([]);
  const [logos, setLogos] = useState([]);
  const [currentIndex, setCurrentIndex] = useState(0);
  const [testimonials, setTestimonials] = useState([]);
  const [expandedTesti, setExpandedTesti] = useState(null);
  const [aboutData, setAboutData] = useState(null);
  const [categories, setCategories] = useState([{ id: "All", name: "All" }]);
  const [loading, setLoading] = useState(true);
  const [selectedCategory, setSelectedCategory] = useState("All");

  // LOADING
  const [loadingNews, setLoadingNews] = useState(true);
  const [loadingProjects, setLoadingProjects] = useState(true);
  const [loadingSlides, setLoadingSlides] = useState(true);
  const [loadingPricing, setLoadingPricing] = useState(true);
  const [loadingLogos, setLoadingLogos] = useState(true);
  const [loadingTestimoni, setLoadingTestimoni] = useState(true);
  const [loadingAbout, setLoadingAbout] = useState(true);

  
  const navigate = useNavigate(); // ✅ Panggil useNavigate()

  

  // News data
  useEffect(() => {
    axios
      .get("http://localhost:8080/news")
      .then((response) => {
        console.log("News Data:", response.data); // Debugging
        if (response.data.status) {
          const sortedNews = response.data.data.sort((a, b) => b.news_id - a.news_id);
          setNews(sortedNews);
        }
      })
      .catch((error) => {
        console.error("Error fetching news:", error);
      })
       .finally(() => setLoadingNews(false));
  }, []);

  // Projects data
  useEffect(() => {
    const fetchData = async () => {
      try {
        const [projectsRes, categoriesRes] = await Promise.all([
          axios.get("http://localhost:8080/projects"),
          axios.get("http://localhost:8080/categories/")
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
  const currentProjects = filteredProjects.slice(0,3);

    const toggleExpand = (id) => {
      setExpandedTesti((prev) => (prev === id ? null : id));
    };

  //Slideshow data
  useEffect(() => {
    axios
      .get("http://localhost:8080/slideshow")
      .then((response) => {
        if (Array.isArray(response.data)) {
          setSlides(response.data);
        } else if (response.data && Array.isArray(response.data.data)) {
          setSlides(response.data.data);
        }
      })
      .catch((error) => console.error("Error fetching slideshow data:", error))
      .finally(() => setLoadingSlides(false));
  }, []);

  // Function untuk pindah ke slide berikutnya
  const nextSlide = () => {
    setCurrentIndex((prevIndex) => (prevIndex + 1) % slides.length);
  };

  // Function untuk pindah ke slide sebelumnya
  const prevSlide = () => {
    setCurrentIndex((prevIndex) =>
      prevIndex === 0 ? slides.length - 1 : prevIndex - 1
    );
  };

  // Autoplay setiap 5 detik
  useEffect(() => {
    const interval = setInterval(() => {
      nextSlide();
    }, 5000);
    return () => clearInterval(interval);
  }, [slides]);

  useEffect(() => {
    // Ambil data pricing dari API atau backend
    fetch("http://localhost:8080/pricing")
      .then(response => response.json())
      .then(data => setPricingPlans(data))
      .catch(error => console.log(error))
      .finally(() => setLoadingPricing(false));
  }, []);

  useEffect(() => {
    axios
      .get("http://localhost:8080/logo") // Endpoint API untuk mengambil data logo
      .then((response) => {
        if (response.data) {
          setLogos(response.data); // Menyimpan data logo dalam state
        }
      })
      .catch((error) => {
        console.error("Error fetching logos:", error);
      })
      .finally(() => setLoadingLogos(false));
  }, []);

  const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', { style: 'decimal' }).format(price);
  };

  // Fetch data testimoni
  useEffect(() => {
    axios
      .get("http://localhost:8080/testimoni")
      .then((response) => {
        console.log("Data testimoni:", response.data); // Debugging
  
        if (response.data && Array.isArray(response.data.data)) {
          const sortedTestimonials = response.data.data.sort(
            (a, b) => b.testimoni_id - a.testimoni_id
          );
          setTestimonials(sortedTestimonials);
        } else {
          console.error("Format data tidak sesuai:", response.data);
        }
      })
      .catch((error) => {
        console.error("Error fetching testimonials:", error);
      })
      .finally(() => setLoadingTestimoni(false));
  }, []);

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

  const isLoadingAll =
  loadingNews ||
  loadingProjects ||
  loadingSlides ||
  loadingPricing ||
  loadingLogos ||
  loadingTestimoni ||
  loadingAbout;

if (isLoadingAll) {
  return (
    <div className="loading-container">
      <div className="spinner"></div>
      <p className="loading-text">Loading homepage...</p>
    </div>
  );
}


  
  return (
    <div>
      {/* Slideshow */}
      <section className="custom-carousel-container">
        <div
          className="custom-carousel"
          style={{ transform: `translateX(-${currentIndex * 100}%)` }}
        >
          {slides.map((item) => (
            <div
            key={item.slideshow_id}
            className="custom-slide"
            style={{
              backgroundImage: `url("http://localhost:8080/image_slideshow/${item.image}")`,
              opacity: "",
            }}
          >
            <div className="custom-banner-info" style={{ position: "relative", zIndex: 2 }}>
              <h2>{item.title}</h2>
              <p>{item.description}</p>
            </div>
          </div>          
          ))}
        </div>

        {/* Tombol Navigasi */}
        {/* <button className="custom-prev" onClick={prevSlide}>&#10094;</button>
        <button className="custom-next" onClick={nextSlide}>&#10095;</button> */}

        {/* Indikator Bulat */}
        <div className="custom-dots">
          {slides.map((_, index) => (
            <span
              key={index}
              className={`custom-dot ${index === currentIndex ? "custom-active" : ""}`}
              onClick={() => setCurrentIndex(index)}
            ></span>
          ))}
        </div>
      </section>

      {/* About Section */}
      <section className="about-section about-reverse">
        <div className="container mt-5">
        <h3 className="title-big text-center  mt-5" style={{ color: "#001233", fontWeight: "500", fontSize: "35px", marginBottom : "35px" }}>
          About Techintif
          </h3>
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

        {/* LOGO */}
      <section className="w3l-clients py-5" id="clients">
        <div className="container text-center">
          {/* Title and Description */}
          <h3 className="title-big text-center mt-3 mb-4" style={{ color: "#001233", fontWeight: "500", fontSize: "35px",  }}>
          Mitra Strategis dalam Kolaborasi Inovasi
                </h3>
          <p className="mb-sm-5 sample text-center" style={{ color: "#001233", fontSize: "17px" }}>
          Bersama mitra-mitra terpercaya, kami membangun sinergi untuk mendorong inovasi dan menciptakan  <br />solusi teknologi yang berdampak positif pada perkembangan teknologi.
          </p>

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

      {/* PRICING */}
      <div className="pricing-container">
        <h3
          className="title-big text-center mb-4"
          style={{ color: "#001233", fontWeight: "500", fontSize: "35px" }}
        >
          Paket Harga Kami
        </h3>
        <p
          className="mb-sm-4 mb-3 sample text-center"
          style={{ color: "#001233", fontSize: "17px" }}
        >
          Kami menawarkan beragam paket harga yang fleksibel, dirancang untuk memenuhi kebutuhan dan anggaran Anda. 
          <br />Temukan solusi terbaik untuk proyek pengembangan perangkat lunak Anda di sini.
        </p>

        <div className="pricing-cards">
          {pricingPlans.map((plan, index) => (
            <div
              key={plan.pricing_id}
              className={`pricing-card ${index === 1 ? "active-card" : ""}`}
            >
              <div className="card-content">
                <p className="price">
                  Rp {formatPrice(plan.price)} <span>/month</span>
                </p>
                <h3>{plan.name}</h3>

                {/* Tambahan wrapper flex */}
                <div className="features-and-button">
                  <ul className="features">
                    {plan.feature_1 && <li>{plan.feature_1}</li>}
                    {plan.feature_2 && <li>{plan.feature_2}</li>}
                    {plan.feature_3 && <li>{plan.feature_3}</li>}
                    {plan.feature_4 && <li>{plan.feature_4}</li>}
                    {plan.feature_5 && <li>{plan.feature_5}</li>}
                  </ul>

                  <button
                    className="choose-plan-btn"
                    onClick={() => navigate("/contact")}
                  >
                    Choose Plan
                  </button>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>


      {/* PROJECT HOME */}
      <section className="w3l-courses">
        <div className="blog pb-5" id="courses">
          <div className="container py-lg-5 py-md-4 py-2">
          <h3 className="title-big text-center mb-3 mt-2" style={{ color: "#001233", fontWeight: "500", fontSize: "35px", marginTop: "-40px" }}>
            Portofolio Produk
          </h3>
          <p className="mb-sm-4 sample text-center" style={{ color: "#001233", fontSize: "17px" }}>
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
      </div>
      </section>

      {/* NEWS */}
      <div className="w3l-homeblock3 py-5">
        <div className="container py-lg-5 py-md-4 py-2">
          <h3 className="title-big text-center mb-4" style={{ color: "#001233", fontWeight: "500", fontSize: "35px", marginTop: "-40px" }}>
            Berita Terbaru
          </h3>
          <p className="mb-sm-5 mb-3 sample text-center" style={{ color: "#001233", fontSize: "17px" }}>
          Ikuti terus perkembangan terbaru dari Techintif! Temukan informasi terkini tentang proyek-proyek inovatif kami, kerjasama strategis 
          <br />yang kami bangun, update fitur dan layanan terbaru, serta pencapaian dan prestasi yang membanggakan.
          </p>
          <div className="row top-pics">
            {news.length >= 3 && (
              <>
                {/* Top Pic 1 - Berita Terbaru */}
                <div className="col-md-6">
                <div className="top-pic1 position-relative">
                    {/* Gambar utama */}
                    <img
                      src={`http://localhost:8080/image_news/${news[0]?.image}`}
                      alt="News Image"
                      className="img-fluid w-100 h-100 position-absolute"
                      style={{
                        objectFit: "cover",
                        borderRadius: "var(--border-radius)",
                        zIndex: "-1",
                        top: 0,
                        left: 0,
                      }}
                    />
                    {/* Overlay untuk efek gelap */}
                    <div className="overlay"></div>
                                    {/* Konten berita */}
                    <div className="card-body blog-details position-relative">
                      <Link to={`/news-content/${news[0].news_id}`} className="blog-desc">
                      ❝ {news[0].title}
                      </Link>
                    </div>
                  </div>
                </div>

                {/* Top Pic 2 & 3 - Berita Kedua dan Ketiga */}
                <div className="col-md-6 mt-md-0 mt-4">
                  {/* Top Pic 2 */}
                  <div className="top-pic2 position-relative">
                    {/* Gambar utama */}
                    <img
                      src={`http://localhost:8080/image_news/${news[1]?.image}`}
                      alt="News Image"
                      className="img-fluid w-100 h-100 position-absolute"
                      style={{
                        objectFit: "cover",
                        borderRadius: "var(--border-radius)",
                        zIndex: "-1",
                        top: 0,
                        left: 0,
                      }}
                    />
                    {/* Overlay untuk efek gelap */}
                    <div className="overlay"></div>

                    {/* Konten berita */}
                    <div className="card-body blog-details position-relative">
                      <Link to={`/news-content/${news[1].news_id}`} className="blog-desc">
                      ❝ {news[1].title}
                      </Link>
                    </div>
                  </div>

                  <div className="mt-4">
                    {/* Top Pic 3 */}
                    <div className="top-pic3 position-relative">
                      {/* Gambar utama */}
                      <img
                        src={`http://localhost:8080/image_news/${news[2]?.image}`}
                        alt="News Image"
                        className="img-fluid w-100 h-100 position-absolute"
                        style={{
                          objectFit: "cover",
                          borderRadius: "var(--border-radius)",
                          zIndex: "-1",
                          top: 0,
                          left: 0,
                        }}
                      />
                      {/* Overlay untuk efek gelap */}
                      <div className="overlay"></div>

                      {/* Konten berita */}
                      <div className="card-body blog-details position-relative">
                        <Link to={`/news-content/${news[2].news_id}`} className="blog-desc">
                        ❝ {news[2].title}
                        </Link>
                      </div>
                    </div>
                  </div>
                </div>
              </>
            )}
          </div>
          <div className="mt-5 text-more">
  <p className="pt-md-10 sample text-center" style={{fontSize: "17px"}}>
    Temukan berita menarik lainnya tentang prestasi, inovasi, dan kegiatan Techintif yang inspiratif.
  </p>
  <div className="text-center">
      <button className="btn-project" onClick={() => navigate("/news")}>
        Lihat Semua berita
        <span className="fa fa-long-arrow-right" style={{ color: "white" }}></span>
      </button>
    </div>
</div>

        </div>
      </div>


      {/* TESTIMONI SECTION */}
      <section className="testimonials-section" style={{ position: "relative", padding: "40px 0" }}>
  <div className="container-testimoni">
    <h3
      className="title-big text-center mb-5"
      style={{
        color: "#001233",
        fontWeight: "500",
        fontSize: "35px",
        marginTop: "-30px",
      }}
    >
      Kata Mereka Tentang Kami
    </h3>

    {/* Navigasi panah kiri-kanan */}
    <div className="custom-swiper-prev">
      ‹
    </div>
    <div className="custom-swiper-next">
      ›
    </div>

    {/* SWIPER */}
    <Swiper
  modules={[Navigation, Autoplay]}
  spaceBetween={20}
  slidesPerView={4}
  autoplay={{ delay: 3000 }}
  navigation={{
    nextEl: ".custom-swiper-next",
    prevEl: ".custom-swiper-prev",
  }}
  loop
  breakpoints={{
    0: {
      slidesPerView: 1,
  
    },
    576: {
      slidesPerView: 2,
    },
    992: {
      slidesPerView: 3,
    },
    1024: { slidesPerView: 4 },
  }}>

      {testimonials.slice(0, 8).map((item) => {
        const isExpanded = expandedTesti === item.testimoni_id;
        const shortText =
          item.testimoni.length > 110
            ? item.testimoni.slice(0, 110) + "..."
            : item.testimoni;

        return (
          <SwiperSlide key={item.testimoni_id}>
            <div className="testimonial-card">
              <div
                className="testimonial-info"
                style={{
                  display: "flex",
                  alignItems: "center",
                  gap: "15px",
                  marginBottom: "15px",
                }}
              >
                <img
                  src={`http://localhost:8080/image_testimoni/${item.image}`}
                  alt={item.name}
                  className="testimonial-img"
                  style={{
                    width: "60px",
                    height: "60px",
                    borderRadius: "50%",
                    objectFit: "cover",
                  }}
                />
                <div>
                  <h5 className="testimonial-name">{item.name}</h5>
                  <span className="testimonial-position">
                    {item.position}
                  </span>
                </div>
              </div>

              <p
                className="testimonial-text"
                style={{ fontSize: "15px", color: "#555" }}
              >
                "{isExpanded ? item.testimoni : shortText}"
              </p>

              {item.testimoni.length > 110 && (
                <span
                  onClick={() => toggleExpand(item.testimoni_id)}
                  style={{
                    fontStyle: "italic",
                    fontSize: "15px",
                    color: "#767678",
                    cursor: "pointer",
                    textDecoration: "none",
                    display: "inline-block",
                    marginTop: "5px",

                  }}
                >
                  {isExpanded ? "Show less" : "Read more"}
                </span>
              )}
            </div>
          </SwiperSlide>
        );
      })}
    </Swiper>

          {/* Section Bawah */}
          <div className="case-study-section text-center mt-5">
            <h3 className="case-study-title" style={{ fontSize: '28px', color: '#001233', fontWeight: '500' }}>
            Pilih layanan kami dan jadilah seperti mereka
            </h3>
            <button
              className="case-study-btn mt-3"
              onClick={() => navigate("/contact")}
            >
              Hubungi kami
            </button>
          </div>
        </div>
      </section>

    </div>
  );
}

export default Home;
