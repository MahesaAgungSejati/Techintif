import React, { useState, useEffect } from "react";
import { Link } from "react-router-dom";
import "./News.css";

const News = () => {
  const [newsList, setNewsList] = useState([]);
  const [searchTerm, setSearchTerm] = useState("");
  const [currentPage, setCurrentPage] = useState(1);
  const [loadingNews, setLoadingNews] = useState(true);
  const newsPerPage = 9;

  useEffect(() => {
    fetch("http://localhost:8080/news")
      .then((response) => response.json())
      .then((data) => {
        const sortedNews = data.data.sort((a, b) => b.news_id - a.news_id);
        setNewsList(sortedNews);
      })
      .catch((error) => console.error("Error fetching news data:", error))
      .finally(() => setLoadingNews(false));
  }, []);

  const filteredNews = newsList.filter((news) =>
    news.title.toLowerCase().includes(searchTerm.toLowerCase())
  );

  const indexOfLastNews = currentPage * newsPerPage;
  const indexOfFirstNews = indexOfLastNews - newsPerPage;
  const currentNews = filteredNews.slice(indexOfFirstNews, indexOfLastNews);
  const totalPages = Math.ceil(filteredNews.length / newsPerPage);

  const paginate = (pageNumber) => {
    if (pageNumber >= 1 && pageNumber <= totalPages) {
      setCurrentPage(pageNumber);
    }
  };

  const truncateContent = (content, maxLength) => {
    const tempDiv = document.createElement("div");
    tempDiv.innerHTML = content;
    let textContent = tempDiv.textContent || tempDiv.innerText;

    return textContent.length > maxLength
      ? textContent.substring(0, maxLength) + "..."
      : textContent;
  };

  const loading =
  loadingNews;

  if (loading) {
    return (
      <div className="loading-container">
        <div className="spinner"></div>
        <p className="loading-text">Loading Berita...</p>
      </div>
    );
  }

  return (
    <div>
      {/* Hero Section dengan Gambar */}
      <div className="news-hero">
        <div className="news-overlay">
          <h1 className="news-title-page">Jelajahi Berita</h1>
          <p className="news-subtitle-page">Ikuti terus perkembangan berita terbaru dari Techintif!</p>
        </div>
      </div>

      <div className="news-container">
        <label htmlFor="category" className="mr-2">
          Search by Title:
        </label>
        <input
          type="text"
          placeholder="⌕  Search news..."
          className="search-bar"
          value={searchTerm}
          onChange={(e) => setSearchTerm(e.target.value)}
        />

        <div className="news-grid">
          {currentNews.map((news) => (
            <Link to={`/news-content/${news.news_id}`} key={news.news_id} className="news-item">
              <img
                src={`http://localhost:8080/image_news/${news.image}`}
                alt={news.title}
                className="news-image-list"
              />
              <div className="news-list-text">
                <h2>{news.description}</h2>
                <h3>{news.title}</h3>
                <p>{truncateContent(news.content, 120)}</p>
                <Link to={`/news-content/${news.news_id}`} className="read-more-link">
                  Read more...
                </Link>
              </div>
            </Link>
          ))}
        </div>

        {/* Pagination */}
        <div className="pagination-container">
          <button
            className={`pagination-button ${currentPage === 1 ? "disabled" : ""}`}
            disabled={currentPage === 1}
            onClick={() => paginate(currentPage - 1)}
          >
            &#10094;
          </button>

          {[...Array(totalPages)].map((_, index) => (
            <button
              key={index}
              onClick={() => paginate(index + 1)}
              className={`pagination-button ${currentPage === index + 1 ? "active" : ""}`}
            >
              {index + 1}
            </button>
          ))}

          <button
            className={`pagination-button ${currentPage === totalPages ? "disabled" : ""}`}
            disabled={currentPage === totalPages}
            onClick={() => paginate(currentPage + 1)}
          >
            &#10095;
          </button>
        </div>
      </div>
    </div>
  );
};

export default News;
