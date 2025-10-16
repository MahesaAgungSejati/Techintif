import React, { useState } from "react";
import axios from "axios";
import Swal from "sweetalert2"; // Import SweetAlert2

function Contact() {
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    nama_perusahaan: "",
    jenis_industri: "",
    alamat_perusahaan: "",
    no_telepon: "",
    info: "",
    message_content: "",
  });

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData({ ...formData, [name]: value });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    try {
      const response = await axios.post("http://localhost:8080/message", formData, {
        headers: { "Content-Type": "application/json" },
      });

       // Alert berhasil kirim
       Swal.fire({
        title: "Success!",
        text: response.data.message,
        icon: "success",
        confirmButtonText: "OK",
        timer: 3000,
        // showConfirmButton: false,
      });

      // Reset form
      setFormData({
        name: "",
        email: "",
        nama_perusahaan: "",
        jenis_industri: "",
        alamat_perusahaan: "",
        no_telepon: "",
        info: "",
        message_content: "",
      });
    } catch (error) {
      if (error.response) {
        console.error(error.response.data.errors);
        
        // Alert gagal kirim
        Swal.fire({
          title: "Error!",
          text: "Failed to send message: " + JSON.stringify(error.response.data.errors),
          icon: "error",
          confirmButtonText: "Try Again",
        });
      } else {
        console.error("Error:", error.message);
        
        Swal.fire({
          title: "Oops!",
          text: "An unexpected error occurred.",
          icon: "warning",
          confirmButtonText: "OK",
        });
      }
    }
  };

  return (
    <div>
      {/* Hero Section */}
      <section className="hero-section-contact">
        <div className="contact-overlay">
          <h1 className="contact-title">Hubungi Kami</h1>
          <p className="contact-subtitle">Hubungi kami untuk pertanyaan atau bantuan apapun.</p>
        </div>
      </section>

      {/* Contact Block */}
      <section className="w3l-contact-1 pb-5" id="contact">
        <div className="contacts-9 py-lg-5 py-md-4">
          <div className="container">
            <div className="d-grid contact-view">
              <div className="cont-details">
                <h4 className="title-small">Hubungi kami</h4>
                <h3 className="title-big mb-4">Jangan ragu untuk menghubungi kami</h3>
                <p className="mb-sm-5 mb-4">
                Mulailah bekerja dengan Kami, Kami menjamin bahwa Anda akan dapat menyelesaikan masalah apa pun dalam waktu 24 jam.
                </p>
                <div className="cont-top">
                  <div className="cont-left text-center">
                    <span className="fa fa-map-marker"></span>
                  </div>
                  <div className="cont-right">
                    <h6>Alamat kantor pusat kami</h6>
                    <p>Jl. Imam Bonjol, Sumbersoko, Pandean, Kec. Mejayan, Kabupaten Madiun, Jawa Timur 63153</p>
                  </div>
                </div>
                <div className="cont-top margin-up">
                  <div className="cont-left text-center">
                    <span className="fa fa-envelope" style={{color : "#787CFE"}}></span>
                  </div>
                  <div className="cont-right">
                    <h6>Hubungi kami lewat email</h6>
                    <p>
                      <a href="" className="mail">d3tifpsdku@gmail.com</a>
                    </p>
                  </div>
                </div>

                <div className="cont-top margin-up">
                  <div className="cont-left text-center">
                    <span className="fa fa-phone"></span>
                  </div>
                  <div className="cont-right">
                    <h6>Hubungi kami di nomor dibawah</h6>
                    <p>+62 856-0423-6501</p>
                    <p>
                    <a
                      href="https://wa.me/6285604236501"
                      target="_blank"
                      rel="noopener noreferrer"
                      className="whatsapp-link"
                      style={{ display: "flex", alignItems: "center", textDecoration: "none", color: "green", fontWeight: "bold" }}
                    >
                      <span style={{ marginRight: "8px" }}>atau Klik untuk terhubung via WhatsApp</span>
                      <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" width="24" height="24" />
                    </a>
                  </p>
                </div>
              </div>

              </div>
              <div className="map-content-9">
                <h5 className="mb-sm-4 mb-3">Tulis pesan anda</h5>
                <form onSubmit={handleSubmit}>
                  <div className="twice-two">
                    <input type="text" className="form-control" name="name" placeholder="Nama" value={formData.name} onChange={handleChange} required />
                    <input type="email" className="form-control" name="email" placeholder="Email" value={formData.email} onChange={handleChange} required />
                  </div>
                  <div className="twice">
                    <input type="text" className="form-control" name="nama_perusahaan" placeholder="Nama perusahaan" value={formData.nama_perusahaan} onChange={handleChange} required />
                  </div>
                  <div className="twice">
                    <input type="text" className="form-control" name="jenis_industri" placeholder="Tipe industri" value={formData.jenis_industri} onChange={handleChange} required />
                  </div>
                  <div className="twice">
                    <input type="text" className="form-control" name="alamat_perusahaan" placeholder="Alamat perusahaan" value={formData.alamat_perusahaan} onChange={handleChange} required />
                  </div>
                  <div className="twice">
                    <input type="tel" className="form-control" name="no_telepon" placeholder="No telepon" value={formData.no_telepon} onChange={handleChange} required />
                  </div>
                  <div className="twice">
                    <input type="text" className="form-control" name="info" placeholder="Dari mana anda tahu Techintif?" value={formData.info} onChange={handleChange} required />
                  </div>
                  <textarea name="message_content" className="form-control" placeholder="Pesan dan kebutuhan anda" value={formData.message_content} onChange={handleChange} required></textarea>
                  <div className="text-right">
                    <button type="submit" className="btn btn-primary btn-style mt-5">Kirim Pesan</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Google Maps */}
      <div className="map-iframe">
        <iframe
          title="map"
          src={`https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15813.88442433594!2d111.659812!3d-7.556420!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMzMnMjMuMSJTIDExMcKwMzknMzUuMyJF!5e0!3m2!1sen!2sid!4v1697546651531!5m2!1sen!2sid`}
          width="100%"
          height="400"
          frameBorder="0"
          style={{ border: "0px" }}
          allowFullScreen=""
        ></iframe>
      </div>
    </div>
  );
}

export default Contact;
