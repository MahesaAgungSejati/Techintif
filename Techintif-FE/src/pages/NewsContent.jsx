import React, { useState, useEffect } from "react";
import { useParams, Link } from "react-router-dom";
import "./NewsContent.css";

const NewsContent = () => {
  const { id } = useParams();
  const [news, setNews] = useState(null);
  const [allNews, setAllNews] = useState([]);
  const [randomNews, setRandomNews] = useState([]);
  const [loadingNews, setLoadingNews] = useState(true);

  // Fungsi untuk mengacak array
  const shuffleArray = (array) => {
    let shuffled = [...array];
    for (let i = shuffled.length - 1; i > 0; i--) {
      let j = Math.floor(Math.random() * (i + 1));
      [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }
    return shuffled;
  };

  useEffect(() => {
    // Fetch the main news article by ID
    fetch(`http://localhost:8080/news/${id}`)
      .then((response) => response.json())
      .then((data) => setNews(data))
      .catch((error) => console.error("Error fetching news data:", error));
  }, [id]);

  useEffect(() => {
    fetch("http://localhost:8080/news")
      .then((response) => response.json())
      .then((result) => {
        console.log("Fetched data:", result); // Debugging
        if (Array.isArray(result.data)) {
          setAllNews(result.data); // Simpan data asli
        } else {
          console.error("API response is not an array:", result);
        }
      })
      .catch((error) => console.error("Error fetching all news:", error))
      .finally(() => setLoadingNews(false));
  }, []);

  useEffect(() => {
    if (allNews.length > 0) {
      // Acak berita dan ambil 3 item, pastikan tidak termasuk berita utama
      const shuffledNews = shuffleArray(allNews.filter((item) => item.news_id !== id)).slice(0, 7);
      setRandomNews(shuffledNews);
    }
  }, [allNews, id]); // Acak ulang setiap kali berita diubah atau ID berita berubah

  if (!news) {
    return <div>Loading...</div>;
  }

  const truncateTitle = (title, maxLength) => {
    // Hilangkan tag HTML menggunakan regex
    const tempDiv = document.createElement("div");
    tempDiv.innerHTML = title;
    let textTitle = tempDiv.textTitle || tempDiv.innerText;
    
    // Potong konten jika panjang melebihi maxLength
    return textTitle.length > maxLength
      ? textTitle.substring(0, maxLength) + "..."
      : textTitle;
  };
  
  const truncateContent = (content, maxLength) => {
    // Hilangkan tag HTML menggunakan regex
    const tempDiv = document.createElement("div");
    tempDiv.innerHTML = content;
    let textContent = tempDiv.textContent || tempDiv.innerText;
    
    // Potong konten jika panjang melebihi maxLength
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
    <div className="news-content-container">
      <div className="main-news">
        <h1 className="news-title">{news.title}</h1>
        <h3 className="news-author">{news.created_at}</h3>
        <div className="news-image">
          <img
            src={`http://localhost:8080/image_news/${news.image}`}
            alt={news.title}
            className="news-img"
          />
        </div>
        <div
          className="news-body"
          dangerouslySetInnerHTML={{ __html: news.content }}
        />
      </div>
      <aside className="sidebar-news">
        <h2>Other News</h2>
        {randomNews.map((item) => (
          <div key={item.id} className="sidebar-news-item">
            <Link to={`/news-content/${item.news_id}`} className="sidebar-news-link">
              <img
                src={`http://localhost:8080/image_news/${item.image}`}
                alt={item.title}
                className="sidebar-news-img"
              />
              <div className="sidebar-news-text">
                <h3 className="sidebar-news-title">{truncateTitle(item.title, 60)}</h3>
                <p className="sidebar-news-content">{truncateContent(item.content, 130)}</p>
                {/* <p className="sidebar-news-description">{item.description}</p> */}
              </div>
            </Link>
          </div>
        ))}
      {/* View All News Button */}
      <div className="view-all-news">
        <Link to="/news" className="view-all-news-link">
          View All News ➡
        </Link>
        </div>
      </aside>
    </div>
  );
};

export default NewsContent;
