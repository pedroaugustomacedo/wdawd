<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>gzrgarage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="https://i.ibb.co/ksx3WJnk/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="https://i.ibb.co/FktKfz4M/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="https://i.ibb.co/JjcyNp1H/apple-touch-icon.png">
</head>
<style>
.hero{
  min-height: 85vh;
  margin: 24px;
  border-radius: 40px;
  overflow: hidden;
  background: #050505 center / cover no-repeat;
  position: relative;

  /* DESKTOP 4K */
  background-image: url("https://res.cloudinary.com/duxkul2af/image/upload/f_auto,q_auto,w_2560/Bon%C3%A9s_que_definem_seu_estilo_urbano1_mgjbew");
}

/* DESKTOP */
@media (max-width: 1440px){
  .hero{
    background-image: url("https://res.cloudinary.com/duxkul2af/image/upload/f_auto,q_auto,w_1920/Design_sem_nome_9_cvh8qc");
  }
}

/* TABLET */
@media (max-width: 1024px){
  .hero{
    min-height: 70vh;
    margin: 18px;
    border-radius: 32px;

    background-image: url("https://res.cloudinary.com/duxkul2af/image/upload/f_auto,q_auto,w_1200/Design_sem_nome_11_hxwtog");
  }
}

/* MOBILE */
@media (max-width: 768px){
  .hero{
    min-height: 62vh;
    margin: 14px;
    border-radius: 26px;
    background-position: center top;

    background-image: url("https://res.cloudinary.com/duxkul2af/image/upload/f_auto,q_auto,w_900/Design_sem_nome_12_uiyh0e");
  }
}

/* MOBILE L */
@media (max-width: 425px){
  .hero{
    min-height: 64vh;
    margin: 10px;
    border-radius: 22px;

    background-image: url("https://res.cloudinary.com/duxkul2af/image/upload/f_auto,q_auto,w_720/Design_sem_nome_12_uiyh0e");
  }
}

/* MOBILE M */
@media (max-width: 375px){
  .hero{
    min-height: 62vh;

    background-image: url("https://res.cloudinary.com/duxkul2af/image/upload/f_auto,q_auto,w_640/Design_sem_nome_12_uiyh0e");
  }
}

    /* ===== CONTATO PREMIUM ===== */
    .contact {
        background:
            radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.045), transparent 40%),
            radial-gradient(circle at 80% 0%, rgba(255, 255, 255, 0.035), transparent 45%),
            linear-gradient(135deg, #050505, #000000);

        margin: 24px;
        margin-bottom: 8px;
        border-radius: 42px;

        padding: 70px 40px 65px;
        position: relative;
        overflow: hidden;
    }

    /* Luz ambiente */
    .contact::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.08), transparent 70%);
        bottom: -220px;
        left: -220px;
        filter: blur(40px);
    }

    /* GRID */
    .contact-grid {
        max-width: 1200px;
        margin: auto;
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        align-items: center;
        gap: 55px;
        position: relative;
        z-index: 2;
    }

    /* TEXTO */
    .contact-text {
        color: white;
    }

    .contact-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.14);
        padding: 9px 22px;
        border-radius: 999px;
        font-size: 0.75rem;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        margin-bottom: 22px;
    }

    .contact-text h2 {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.05;
        margin-bottom: 18px;
    }

    .contact-text h2 span {
        background: linear-gradient(90deg, #ffffff, #bfbfbf);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .contact-text p {
        color: rgba(255, 255, 255, 0.75);
        max-width: 460px;
        line-height: 1.65;
        font-size: 0.95rem;
    }

    /* ===== INFO CARDS ===== */
    .contact-info {
        display: grid;
        gap: 18px;
    }

    /* ITEM */
    .contact-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 18px 0;
        transition: transform 0.3s ease;
    }

    .contact-item:hover {
        transform: translateX(6px);
    }

    /* ICON PILL */
    .contact-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #ffffff, #d6d6d6);
        box-shadow: 0 8px 22px rgba(255, 255, 255, 0.18),
            inset 0 0 0 1px rgba(255, 255, 255, 0.6);
        flex-shrink: 0;
        transition: 0.35s ease;
    }

    .contact-item:hover .contact-icon {
        transform: scale(1.08) rotate(-4deg);
    }

    /* SVG */
    .icon-svg {
        width: 20px;
        height: 20px;
        color: #000;
    }

    /* TEXTO ITEM */
    .contact-text-info {
        display: flex;
        flex-direction: column;
    }

    .contact-text-info small {
        font-size: 0.72rem;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.55);
        margin-bottom: 4px;
    }

    .contact-text-info strong {
        font-size: 1rem;
        color: #fff;
        font-weight: 600;
    }

    /* RESPONSIVO */
    @media (max-width: 900px) {
        .contact-grid {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 45px;
        }

        .contact-item {
            justify-content: center;
        }

        .contact-text-info {
            align-items: center;
        }
    }

    .footer-white-3col {
        background-color: #fdfdfd;
        /* Cor de fundo clara para o rodapé */
        color: #000000;
        padding: 40px 20px 0;
        /* Espaçamento interno */
        border-top: 1px solid #eee;
        /* Linha sutil no topo */
    }

    .footer-container {
        display: flex;
        /* Habilita o layout flexível */
        justify-content: space-between;
        /* Distribui o espaço entre as 3 colunas */
        max-width: 1200px;
        /* Largura máxima do conteúdo */
        margin: 0 auto;
        /* Centraliza o container */
        padding-bottom: 30px;
        /* Espaço antes do copyright */
        flex-wrap: wrap;
        /* Permite quebras de linha em telas pequenas */
    }

    /* Estilo para cada coluna */
    .footer-left,
    .footer-center,
    .footer-right {
        padding: 0 15px;
    }

    /* 1. ESQUERDA: LOGO + FRASE */
    .footer-left {
        flex: 0 1 30%;
        /* Ocupa cerca de 30% da largura */
        min-width: 200px;
        /* Garante que não fique muito pequeno */
    }

    .footer-left .logo-img {
        max-width: 60px;
        /* Tamanho da logo */
        margin-bottom: 10px;
    }

    .footer-tagline {
        font-size: 0.9em;
        line-height: 1.5;
        margin-top: 0;
    }

    /* 2. CENTRO: LINKS INTERNOS */
    .footer-center {
        flex: 0 1 30%;
        /* Ocupa cerca de 30% da largura */
        display: flex;
        flex-direction: column;
        /* Coloca os links um abaixo do outro */
    }

    .footer-title {
        font-size: 1.1em;
        margin-top: 0;
        margin-bottom: 15px;
        color: #000;
    }

    .footer-center a {
        color: #000000;
        text-decoration: none;
        margin-bottom: 8px;
        font-size: 1em;
        transition: color 0.2s;
    }

    .footer-center a:hover {
        color: #007bff;
        /* Cor de destaque ao passar o mouse */
    }

    /* 3. DIREITA: ÍCONES SOCIAIS */
    .footer-right {
        flex: 0 1 30%;
        /* Ocupa cerca de 30% da largura */
    }

    .social-icons-wrapper {
        display: flex;
        gap: 15px;
        /* Espaço entre os ícones */
        align-items: center;
    }

    .social-icon {
        display: block;
        width: 30px;
        /* Tamanho do ícone */
        height: 30px;
        transition: color 0.2s;
    }

    .social-icons-wrapper {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .social-icon:hover {
        color: #007bff;
        /* Cor de destaque ao passar o mouse */
    }

    .icon-svg {
        width: 100%;
        height: 100%;
    }

    /* SEÇÃO DE COPYRIGHT */
    .footer-bottom {
        text-align: center;
        /* Centraliza o texto */
        padding: 15px 20px;
        border-top: 1px solid #eee;
        /* Linha separadora */
        font-size: 0.8em;
        color: #000000;
        margin-top: 20px;
    }

    /* Mídia Query para telas menores */
    @media (max-width: 768px) {
        .footer-container {
            flex-direction: column;
            /* Empilha as colunas */
            gap: 30px;
            /* Espaço entre as colunas empilhadas */
        }

        .footer-left,
        .footer-center,
        .footer-right {
            flex: 1 1 100%;
            /* Ocupa 100% da largura em telas pequenas */
            text-align: center;
            /* Centraliza o conteúdo (exceto logo e ícones) */
            padding: 0;
        }

        /* Ajuste para centralizar logo e frase em telas pequenas */
        .footer-left a {
            display: block;
            text-align: center;
        }

        .footer-center {
            align-items: center;
            /* Centraliza os links em coluna */
        }

        .social-icons-wrapper {
            justify-content: center;
            /* Centraliza os ícones */
        }
    }

    /* ===== PRODUTOS ===== */
    .product-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        transition: transform .3s ease;
        position: relative;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }

    .product-card img {
        border-radius: 20px 20px 0 0;
        height: 560px;
        object-fit: cover;
    }

    .product-title {
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .product-desc {
        font-size: 0.95rem;
        color: black;
        margin-bottom: 18px;
    }

    .price {
        font-size: 1.4rem;
        font-weight: 600;
        color: #16a34a;
    }

    /* Rodapé */
    .product-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* ===== ETIQUETA ESTOQUE ===== */
    .stock-badge {
        position: static;
        /* IMPORTANTÍSSIMO: tira o absolute antigo */
        padding: 6px 14px;
        font-size: 0.75rem;
        font-weight: 800;
        border-radius: 999px;
        letter-spacing: .2px;
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.10);
    }

    /* Cores da etiqueta */
    .in-stock {
        background: #e6f7ee;
        color: #1e7f4f;
    }

    .low-stock {
        background: #fff3cd;
        color: #856404;
    }

    .out-stock {
        background: #fdecea;
        color: #b71c1c;
    }

    /* ===== GALERIA FILTRÁVEL ===== */

    .gallery-filters {
        display: flex;
        justify-content: center;
        gap: 14px;
        margin-bottom: 35px;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 10px 28px;
        border-radius: 999px;
        border: 1px solid #ddd;
        background: #fff;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .filter-btn:hover {
        background: #000;
        color: #fff;
    }

    .filter-btn.active {
        background: #000;
        color: #fff;
    }

    /* GRID */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }

    .gallery-item {
        background: white;
        border-radius: 22px;
        padding: 16px;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
        transition: 0.35s ease;
    }

    .gallery-item img {
        width: 100%;
        border-radius: 18px;
        transition: transform 0.35s ease;
    }

    .gallery-item:hover img {
        transform: scale(1.08);
    }

    /* ESCONDER */
    .gallery-item.hide {
        display: none;
    }

    /* RESPONSIVO */
    @media (max-width: 992px) {
        .gallery-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 576px) {
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* ===== LIGHTBOX FULLSCREEN ===== */
    .lightbox {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.92);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;

        opacity: 0;
        visibility: hidden;
        transition: 0.3s ease;
    }

    .lightbox img {
        max-width: 92%;
        max-height: 92%;
        border-radius: 20px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
        animation: zoomIn 0.35s ease;
    }

    .lightbox.show {
        opacity: 1;
        visibility: visible;
    }

    .lightbox-close {
        position: absolute;
        top: 25px;
        right: 35px;
        font-size: 42px;
        color: #fff;
        cursor: pointer;
    }

    /* ANIMAÇÃO */
    @keyframes zoomIn {
        from {
            transform: scale(0.85);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* ===== PROJETOS LADO A LADO ===== */

    .project-row {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 40px;
        align-items: center;
        margin-bottom: 80px;
    }

    .project-image {
        cursor: pointer;
        overflow: hidden;
        border-radius: 28px;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.12);
    }

    .project-image img {
        width: 100%;
        height: 380px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .project-image:hover img {
        transform: scale(1.06);
    }

    .project-info h3 {
        font-weight: 800;
        margin-bottom: 14px;
    }

    .project-desc {
        font-size: 1.05rem;
        color: black;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .project-info h6 {
        font-weight: 700;
        margin-bottom: 10px;
    }

    .project-list {
        list-style: none;
        padding: 0;
        margin-bottom: 20px;
    }

    .project-list li {
        font-size: 0.95rem;
        margin-bottom: 8px;
    }

    .project-tags {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .project-tags span {
        background: #f3f3f3;
        padding: 7px 16px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    /* RESPONSIVO */
    @media (max-width: 991px) {
        .project-row {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .project-image img {
            height: 300px;
        }
    }

    /* INVERTE LADOS */
    .project-row.reverse {
        grid-template-columns: 1fr 1.2fr;
    }

    .project-row.reverse .project-image {
        order: 2;
    }

    .project-row.reverse .project-info {
        order: 1;
    }

    /* MOBILE SEMPRE NORMAL */
    @media (max-width: 991px) {
        .project-row.reverse {
            grid-template-columns: 1fr;
        }

        .project-row.reverse .project-image,
        .project-row.reverse .project-info {
            order: unset;
        }
    }

    /* BOTÃO */
    .projects-toggle-btn {
        background: #000;
        color: #fff;
        border: none;
        padding: 14px 36px;
        border-radius: 999px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .projects-toggle-btn:hover {
        background: #333;
    }

    /* PROJETO ATUAL */
    .badge-current {
        display: inline-block;
        background: #000;
        color: #fff;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    /* ESCONDER PROJETOS */
    .project-hidden {
        display: none;
    }

    .cart-modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .cart-modal.show {
        display: flex;
    }

    .cart-box {
        background: #fff;
        width: 420px;
        padding: 25px;
        border-radius: 20px;
        position: relative;
    }

    .cart-box h3 {
        margin-bottom: 20px;
    }

    .cart-item {
        display: flex;
        gap: 14px;
        margin-bottom: 15px;
    }

    .cart-item img {
        width: 70px;
        border-radius: 14px;
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-info span {
        display: block;
        font-size: 14px;
        color: #555;
    }

    .cart-item-qty {
        display: flex;
        gap: 8px;
        margin-top: 6px;
    }

    .cart-item-qty button {
        width: 26px;
        height: 26px;
        border: none;
        border-radius: 50%;
        cursor: pointer;
    }

    .cart-total {
        display: flex;
        justify-content: space-between;
        font-size: 18px;
        margin: 20px 0;
    }

    .btn-checkout {
        width: 100%;
        padding: 14px;
        border-radius: 999px;
        border: none;
        background: #000;
        color: #fff;
        cursor: pointer;
    }

    .cart-close {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 28px;
        cursor: pointer;
    }

    /* CHECKOUT */
    .checkout-box {
        display: none;
        background: #fff;
        margin: 30px auto;
        padding: 30px;
        max-width: 480px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .frete-box {
        margin-top: 25px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .frete-box input {
        padding: 12px;
        border-radius: 12px;
        border: 1px solid #ddd;
        font-size: 15px;
    }

    .frete-options {
        display: flex;
        gap: 20px;
        font-size: 14px;
    }

    .frete-options label {
        cursor: pointer;
    }

    .frete-box button {
        padding: 14px;
        border-radius: 999px;
        border: none;
        background: #000;
        color: #fff;
        font-weight: 600;
    }

    /* ===== CHECKOUT PAGE (DENTRO DA PÁGINA) ===== */
    .checkout-page {
        min-height: 60vh;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr 1.1fr 1fr;
        gap: 18px;
    }

    .checkout-card {
        background: #fff;
        border: 1px solid rgba(0, 0, 0, .08);
        border-radius: 18px;
        box-shadow: 0 18px 60px rgba(0, 0, 0, .08);
        overflow: hidden;
    }

    .checkout-card-header {
        padding: 14px 16px;
        border-bottom: 1px solid rgba(0, 0, 0, .08);
        background: linear-gradient(180deg, rgba(0, 0, 0, .03), transparent);
    }

    .ck-img {
        width: 100%;
        border-radius: 14px;
        border: 1px solid rgba(0, 0, 0, .08);
        object-fit: cover;
        aspect-ratio: 1/1;
    }

    .ck-summary {
        border: 1px solid rgba(0, 0, 0, .08);
        border-radius: 14px;
        padding: 12px;
        background: rgba(0, 0, 0, .02);
    }

    .ck-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 6px 4px;
    }

    .ck-total-final {
        border-top: 1px dashed rgba(0, 0, 0, .18);
        margin-top: 6px;
        padding-top: 10px;
        font-size: 1.05rem;
    }

    .ck-items {
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-height: 240px;
        overflow: auto;
        padding-right: 6px;
    }

    .ck-items::-webkit-scrollbar {
        width: 8px;
    }

    .ck-items::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, .15);
        border-radius: 999px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .field label {
        display: block;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        margin-bottom: 6px;
    }

    .field input {
        width: 100%;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid rgba(0, 0, 0, .12);
        outline: none;
        transition: .18s ease;
        font-size: 14px;
    }

    .field input:focus {
        border-color: rgba(0, 0, 0, .35);
        box-shadow: 0 0 0 4px rgba(0, 0, 0, .08);
    }

    .frete-result {
        padding: 12px;
        border-radius: 14px;
        border: 1px solid rgba(0, 0, 0, .08);
        background: rgba(0, 0, 0, .03);
        min-height: 24px;
    }

    .shipping-title {
        font-weight: 900;
        margin-bottom: 10px;
    }

    .ship-option {
        display: flex;
        gap: 10px;
        align-items: center;
        padding: 12px;
        border: 1px solid rgba(0, 0, 0, .10);
        border-radius: 14px;
        cursor: pointer;
        transition: .18s ease;
        margin-bottom: 10px;
        background: #fff;
    }

    .ship-option:hover {
        background: rgba(0, 0, 0, .03);
        border-color: rgba(0, 0, 0, .18);
    }

    .ship-option span strong {
        display: block;
        line-height: 1.1;
    }

    .ship-option span small {
        display: block;
        color: #64748b;
        font-size: 12px;
    }

    .btn-finish {
        width: 100%;
        border: 0;
        border-radius: 999px;
        padding: 14px 16px;
        font-weight: 900;
        cursor: pointer;
        background: #16a34a;
        color: #fff;
        transition: .18s ease;
    }

    .btn-finish:hover {
        filter: brightness(1.05);
    }

    @media (max-width: 992px) {
        .checkout-grid {
            grid-template-columns: 1fr;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =========================
   ALERTA BONITO - CARRINHO VAZIO
========================= */
    .alert-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(6px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 10000;
    }

    .alert-overlay.show {
        display: flex;
    }

    .alert-box {
        background: #ffffff;
        width: 92%;
        max-width: 380px;
        padding: 36px 30px 32px;
        border-radius: 24px;
        text-align: center;
        box-shadow: 0 40px 80px rgba(0, 0, 0, 0.25);
        animation: alertIn 0.35s ease;
    }

    @keyframes alertIn {
        from {
            transform: translateY(20px) scale(0.96);
            opacity: 0;
        }

        to {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
    }

    .alert-icon {
        width: 68px;
        height: 68px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #0f172a;
        color: #fff;
        font-size: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .alert-box h3 {
        font-weight: 800;
        margin-bottom: 10px;
        color: #0f172a;
    }

    .alert-box p {
        color: #475569;
        font-size: 0.95rem;
        margin-bottom: 26px;
    }

    .alert-box button {
        width: 100%;
        padding: 14px;
        border-radius: 999px;
        border: none;
        background: #0f172a;
        color: #fff;
        font-weight: 700;
        cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .alert-box button:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 30px rgba(15, 23, 42, 0.35);
    }

    /* =========================
   CARRINHO NAVBAR (contador + animação)
========================= */
    .cart-count-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        background: #ef4444;
        /* vermelho */
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        opacity: 0;
        transform: scale(0.6);
        transition: all 0.25s ease;
    }

    .cart-count-badge.show {
        opacity: 1;
        transform: scale(1);
    }

    /* animação ao adicionar produto */
    @keyframes cartBounce {
        0% {
            transform: scale(1);
        }

        30% {
            transform: scale(1.15);
        }

        60% {
            transform: scale(0.95);
        }

        100% {
            transform: scale(1);
        }
    }

    .cart-animate {
        animation: cartBounce 0.45s ease;
    }

    /* ===== PREÇO PROMOCIONAL ===== */
    .price-box {
        display: flex;
        flex-direction: column;
        line-height: 1.1;
    }

    .old-price {
        font-size: 0.9rem;
        color: #9ca3af;
        text-decoration: line-through;
        font-weight: 500;
    }

    .price {
        font-size: 1.4rem;
        font-weight: 700;
        color: #16a34a;
        /* verde promoção */
    }

    /* wrapper das badges */
    .badges-top {
        position: absolute;
        top: 14px;
        left: 14px;
        right: 14px;
        z-index: 12;

        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
        pointer-events: none;
        /* não atrapalha clique na imagem */
    }

    /* EDIÇÃO LIMITADA (nova, responsiva + animada) */
    .limited-badge {
        position: static;
        /* nada de left fixo */
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 900;
        letter-spacing: .3px;
        color: #fff;
        box-shadow: 0 16px 34px rgba(0, 0, 0, 0.14);
        background: #b91c1c;

        /* animação sutil */
        animation: limitedPulse 2.2s ease-in-out infinite;
    }

    .limited-badge.danger {
        background: #b91c1c;
    }

    /* pulse glow discreto (premium) */
    @keyframes limitedPulse {

        0%,
        100% {
            transform: translateY(0);
            filter: brightness(1);
        }

        50% {
            transform: translateY(-1px);
            filter: brightness(1.08);
        }
    }

    /* mobile: deixa menor e mais confortável */
    @media (max-width: 576px) {
        .badges-top {
            top: 12px;
            left: 12px;
            right: 12px;
            gap: 8px;
        }

        .stock-badge,
        .limited-badge {
            padding: 5px 12px;
            font-size: 0.72rem;
        }
    }

    /* =========================
   SOBRE GZR – FOTO + HISTÓRIA
========================= */
    .about-gzr {
        margin: 24px;
        border-radius: 42px;
        padding: 40px 40px;

        background:
            radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.06), transparent 40%),
            radial-gradient(circle at 80% 0%, rgba(255, 255, 255, 0.04), transparent 45%),
            linear-gradient(135deg, #050505, #000000);

        color: #fff;
        position: relative;
        overflow: hidden;
    }

    /* luz ambiente */
    .about-gzr::before {
        content: "";
        position: absolute;
        width: 520px;
        height: 520px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.08), transparent 70%);
        bottom: -260px;
        left: -260px;
        filter: blur(50px);
    }

    /* GRID */
    .about-gzr-grid {
        max-width: 1200px;
        margin: auto;
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        /* imagem menor que texto */
        gap: 60px;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    /* ===== IMAGEM (estilo celular) ===== */
    .about-gzr-phone {
        display: flex;
        justify-content: center;
    }

    .phone-frame {
        width: 260px;
        height: 520px;
        border-radius: 36px;
        padding: 12px;

        background: linear-gradient(180deg, #111, #000);
        border: 1px solid rgba(255, 255, 255, 0.18);

        box-shadow:
            0 30px 70px rgba(0, 0, 0, 0.6),
            inset 0 0 0 2px rgba(255, 255, 255, 0.05);

        position: relative;
    }

    /* detalhe do "alto-falante" */
    .phone-frame::before {
        content: "";
        position: absolute;
        top: 10px;
        left: 50%;
        width: 60px;
        height: 6px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.25);
        transform: translateX(-50%);
    }

    .phone-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 26px;
    }

    /* ===== TEXTO ===== */
    .about-gzr-badge {
        display: inline-block;
        padding: 9px 22px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.15);
        font-size: 0.75rem;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        margin-bottom: 22px;
    }

    .about-gzr h2 {
        font-size: clamp(2.3rem, 4.5vw, 3.2rem);
        font-weight: 800;
        line-height: 1.05;
        margin-bottom: 20px;
    }

    .about-gzr h2 span {
        background: linear-gradient(90deg, #ffffff, #bfbfbf);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .about-gzr p {
        color: rgba(255, 255, 255, 0.78);
        line-height: 1.7;
        font-size: 1rem;
        margin-bottom: 18px;
        max-width: 520px;
    }

    /* LISTA */
    .about-gzr-list {
        list-style: none;
        padding: 0;
        margin-top: 10px;
    }

    .about-gzr-list li {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 12px;
        font-weight: 600;
    }

    .about-gzr-list span {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        background: linear-gradient(135deg, #ffffff, #d6d6d6);
        color: #000;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    /* RESPONSIVO */
    @media (max-width: 900px) {
        .about-gzr {
            padding: 60px 30px;
            text-align: center;
        }

        .about-gzr-grid {
            grid-template-columns: 1fr;
            gap: 45px;
        }

        .about-gzr p {
            margin-left: auto;
            margin-right: auto;
        }

        .about-gzr-list li {
            justify-content: center;
        }
    }

    /* ===== BOTÃO BUY GREEN PREMIUM ===== */
    .btn-buy-green {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 10px 25px;
        border-radius: 999px;
        border: none;

        background: linear-gradient(135deg, #16a34a, #15803d);
        color: #ffffff;

        font-weight: 800;
        font-size: 0.95rem;
        letter-spacing: 0.4px;

        cursor: pointer;
        overflow: hidden;

        box-shadow:
            0 10px 30px rgba(22, 163, 74, 0.35),
            inset 0 0 0 1px rgba(255, 255, 255, 0.15);

        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease,
            filter 0.25s ease;
    }

    /* brilho animado */
    .btn-buy-green::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg,
                transparent 35%,
                rgba(255, 255, 255, 0.35),
                transparent 65%);
        transform: translateX(-120%);
        transition: transform 0.6s ease;
    }

    /* hover */
    .btn-buy-green:hover {
        transform: translateY(-3px);
        box-shadow:
            0 18px 45px rgba(22, 163, 74, 0.45),
            inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        filter: brightness(1.05);
    }

    .btn-buy-green:hover::before {
        transform: translateX(120%);
    }

    /* clique */
    .btn-buy-green:active {
        transform: translateY(-1px) scale(0.97);
    }

    /* foco acessível */
    .btn-buy-green:focus-visible {
        outline: none;
        box-shadow:
            0 0 0 4px rgba(22, 163, 74, 0.35),
            0 18px 45px rgba(22, 163, 74, 0.45);
    }

    /* =========================
   APP MODE (MOBILE/TABLET)
   Só muda HERO + PRODUTOS
========================= */
    @media (max-width: 992px) {

        /* HERO = mesmo fundo do site */
        .hero {
            margin: 14px;
            padding: 20px;
            border-radius: 26px;
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.06), transparent 40%),
                radial-gradient(circle at 80% 0%, rgba(255, 255, 255, 0.04), transparent 45%),
                linear-gradient(135deg, #050505, #000000);
            min-height: auto;
            overflow: hidden;
        }

        /* GRID: texto esquerda | imagem direita */
        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            align-items: center;
        }

        /* TEXTO — pequeno e limpo */
        .hero-text {
            padding: 0;
            color: #ffffff;
            text-align: left;
        }

        .hero-text h1 {
            font-size: 1.35rem;
            font-weight: 900;
            line-height: 1.1;
            margin: 0;
        }

        .hero-text h1 span {
            background: linear-gradient(90deg, #ffffff, #bfbfbf);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* some com descrição e botões no mobile */
        .hero-text p,
        .hero-buttons {
            display: none !important;
        }

        /* IMAGEM À DIREITA (SEM CAIXA CINZA) */
        .hero-images {
            justify-content: flex-end;
        }

        .cap-card {
            width: 100%;
            height: 240px;
            background: none;
            /* <<< REMOVE retângulo */
            border: none;
            box-shadow: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cap {
            max-height: 470px;
            width: auto;
            filter: drop-shadow(0 16px 26px rgba(0, 0, 0, .65));
        }

        /* remove dots se existir */
        .hero-dots {
            display: none !important;
        }

        /* ===== PRODUTOS: 1 por linha (sem carrossel) ===== */
        #produtos .row.g-4 {
            gap: 14px !important;
        }

        /* força 100% (mesmo no tablet) */
        #produtos .col-md-4.col-sm-6 {
            flex: 0 0 100% !important;
            max-width: 100% !important;
        }

        /* Card produto vira "item app" horizontal */
        #produtos .product-card {
            padding-top: 30px;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 18px 60px rgba(0, 0, 0, 0.10);
            transform: none !important;
            display: grid;
            grid-template-columns: 120px 1fr;
            align-items: stretch;
        }

        #produtos .product-card:hover {
            transform: none;
        }

        #produtos .product-img {
            width: 100%;
            height: 100%;
            min-height: 140px;
            object-fit: cover;
            border-radius: 0;
            grid-column: 1;
            grid-row: 1;
        }

        #produtos .card-body {
            grid-column: 2;
            grid-row: 1;
            padding: 14px 14px 12px;
        }

        /* badges no topo (compactas, app-like) */
        #produtos .badges-top {
            top: 10px;
            left: 10px;
            right: auto;
            gap: 8px;
            pointer-events: none;
        }

        #produtos .stock-badge,
        #produtos .limited-badge {
            font-size: .70rem;
            padding: 5px 10px;
        }

        #produtos .product-title {
            font-size: 1.02rem;
            margin-bottom: 6px;
        }

        #produtos .product-desc {
            font-size: .88rem;
            margin-bottom: 12px;
            color: #0f172a;
            opacity: .85;

            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        #produtos .product-footer {
            gap: 10px;
            align-items: center;
        }

        #produtos .price-box {
            line-height: 1.05;
        }

        #produtos .old-price {
            font-size: .82rem;
        }

        #produtos .price {
            font-size: 1.15rem;
        }

        /* seu botão verde: só ajusta tamanho no mobile */
        #produtos .btn-buy-green {
            padding: 10px 14px;
            font-size: .90rem;
            white-space: nowrap;
        }
    }

    /* ajustes finos em celular */
    @media (max-width: 576px) {
        .hero {
            margin: 12px;
            padding: 14px;
            border-radius: 22px;
        }

        .hero-text {
            padding: 16px 14px;
            border-radius: 20px;
        }

        .cap-card {
            height: 160px;
            border-radius: 20px;
        }

        #produtos .product-card {
            grid-template-columns: 108px 1fr;
        }

        #produtos .btn-buy-green {
            padding: 10px 12px;
        }
    }

    /* =========================
   NAVBAR TOGGLER — PREMIUM CLEAN
========================= */
    .premium-toggler {
        width: 42px;
        height: 42px;
        background: transparent;
        /* sem fundo */
        border: none;
        /* sem borda */
        padding: 0;

        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 6px;

        cursor: pointer;
        transition: transform .2s ease;
    }

    /* remove foco padrão bootstrap */
    .premium-toggler:focus,
    .premium-toggler:focus-visible {
        outline: none;
        box-shadow: none;
    }

    /* leve feedback ao toque */
    .premium-toggler:active {
        transform: scale(0.94);
    }

    /* linhas */
    .premium-toggler span {
        width: 22px;
        height: 2px;
        background: #0f172a;
        /* cor profissional */
        border-radius: 999px;
        transition: all .35s ease;
    }

    /* ===== ANIMAÇÃO PARA X ===== */
    .premium-toggler[aria-expanded="true"] span:nth-child(1) {
        transform: translateY(8px) rotate(45deg);
    }

    .premium-toggler[aria-expanded="true"] span:nth-child(2) {
        opacity: 0;
    }

    .premium-toggler[aria-expanded="true"] span:nth-child(3) {
        transform: translateY(-8px) rotate(-45deg);
    }

    /* ajuste fino mobile */
    @media (max-width: 576px) {
        .premium-toggler {
            width: 40px;
            height: 40px;
        }
    }

    /* =========================
   SOBRE MOBILE/TABLET — IGUAL HERO (sem card cinza)
   phone esquerda / texto direita
========================= */
    @media (max-width: 768px) {

        .about-gzr {
            margin: 12px;
            border-radius: 26px;
            padding: 18px;

            /* SEU FUNDO (igual hero) */
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.06), transparent 40%),
                radial-gradient(circle at 80% 0%, rgba(255, 255, 255, 0.04), transparent 45%),
                linear-gradient(135deg, #050505, #000000);

            color: #fff;
            overflow: hidden;
        }

        /* REMOVE o "quadrado cinza" (card interno) */
        .about-gzr-grid {
            background: none !important;
            border: none !important;
            box-shadow: none !important;

            grid-template-columns: 120px 1fr;
            gap: 12px;
            align-items: center;
        }

        /* phone menor e na esquerda */
        .about-gzr-phone {
            justify-content: flex-start;
        }

        .phone-frame {
            width: 110px;
            height: 220px;
            border-radius: 24px;
            padding: 8px;

            background: linear-gradient(180deg, #111, #000);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.55);
        }

        .phone-frame img {
            width: 100%;
            height: 100%;
            border-radius: 18px;
            object-fit: cover;
        }

        /* textos menores pra não crescer o card */
        .about-gzr-badge {
            padding: 6px 12px;
            font-size: .66rem;
            margin-bottom: 8px;
        }

        .about-gzr h2 {
            font-size: 1.05rem;
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .about-gzr p {
            font-size: .80rem;
            line-height: 1.45;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.78);
            max-width: 100%;
        }

        /* deixa só 2 parágrafos menores e enxutos */
        .about-gzr p:nth-of-type(2) {
            display: none;
            /* se quiser manter, eu ajusto sem esconder */
        }

        .about-gzr-list {
            margin-top: 6px;
        }

        .about-gzr-list li {
            font-size: .78rem;
            gap: 10px;
            margin-bottom: 8px;
        }

        .about-gzr-list span {
            width: 28px;
            height: 28px;
            border-radius: 10px;
            font-size: 13px;
        }
    }

    /* 425px */
    @media (max-width: 425px) {
        .about-gzr {
            padding: 16px;
        }

        .about-gzr-grid {
            grid-template-columns: 105px 1fr;
            gap: 10px;
        }

        .phone-frame {
            width: 100px;
            height: 200px;
        }

        .about-gzr h2 {
            font-size: 1rem;
        }

        .about-gzr p {
            font-size: .78rem;
        }
    }

    /* 375px — empilha pra não apertar */
    @media (max-width: 375px) {
        .about-gzr-grid {
            grid-template-columns: 1fr;
        }

        .about-gzr-phone {
            justify-content: center;
            margin-bottom: 10px;
        }

        .phone-frame {
            width: 140px;
            height: 260px;
        }
    }

    /* =========================
   CONTATO MOBILE/TABLET — IGUAL HERO (SEM CARD CINZA)
========================= */
    @media (max-width: 768px) {

        .contact {
            margin: 12px;
            padding: 18px;
            border-radius: 26px;

            /* MESMO FUNDO DO HERO */
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.06), transparent 40%),
                radial-gradient(circle at 80% 0%, rgba(255, 255, 255, 0.04), transparent 45%),
                linear-gradient(135deg, #050505, #000000);

            color: #fff;
            overflow: hidden;
        }

        /* layout esquerda / direita */
        .contact-grid {
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            align-items: center;

            background: none !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0;
        }

        /* TEXTO À ESQUERDA */
        .contact-text {
            color: #fff;
        }

        .contact-text h2 {
            font-size: 1.05rem;
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .contact-text h2 span {
            background: linear-gradient(90deg, #ffffff, #bfbfbf);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .contact-text p {
            font-size: .80rem;
            color: rgba(255, 255, 255, 0.78);
            margin: 0;
        }

        /* CANAIS À DIREITA */
        .contact-info {
            gap: 10px;
        }

        .contact-item {
            padding: 10px 0;
            gap: 10px;
            background: none;
            border: none;
        }

        .contact-item:hover {
            transform: none;
        }

        .contact-text-info small {
            font-size: .68rem;
            color: rgba(255, 255, 255, 0.55);
        }

        .contact-text-info strong,
        .contact-text-info a {
            font-size: .85rem;
            color: #fff;
        }
    }

    /* ===== AJUSTE 425px ===== */
    @media (max-width: 425px) {
        .contact-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .contact-text h2 {
            font-size: 1rem;
        }

        .contact-text p {
            font-size: .78rem;
        }
    }

    /* ===== AJUSTE 375px ===== */
    @media (max-width: 375px) {
        .contact-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .contact-text {
            text-align: left;
        }

        .contact-info {
            margin-top: 6px;
        }
    }

    /* =========================
   UPSELL (checkout)
========================= */
    .upsell-card {
        margin-top: 18px;
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0, 0, 0, .06);
        box-shadow: 0 18px 50px rgba(0, 0, 0, .06);
        padding: 16px;
    }

    .upsell-head {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: flex-start;
        margin-bottom: 14px;
    }

    .upsell-head h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -0.2px;
    }

    .upsell-head p {
        margin: 6px 0 0;
        font-size: 13px;
        color: rgba(0, 0, 0, .65);
        line-height: 1.3;
    }

    .upsell-badge {
        display: inline-flex;
        align-items: center;
        height: 26px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        background: rgba(16, 185, 129, .12);
        color: #047857;
        border: 1px solid rgba(16, 185, 129, .22);
        white-space: nowrap;
    }

    .upsell-item {
        display: grid;
        grid-template-columns: 92px 1fr;
        gap: 14px;
        align-items: center;
    }

    .upsell-img {
        width: 92px;
        height: 92px;
        object-fit: contain;
        background: white;
        border-radius: 14px;
        border: 1px solid rgba(0, 0, 0, .06);
    }

    .upsell-title {
        font-weight: 900;
        font-size: 14px;
    }

    .upsell-desc {
        margin-top: 4px;
        font-size: 12px;
        color: rgba(0, 0, 0, .65);
        line-height: 1.35;
    }

    .upsell-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 12px;
    }

    .upsell-price-label {
        display: block;
        font-size: 11px;
        color: black;
    }

    .upsell-price {
        display: block;
        font-size: 11px;
        color: #047857;
    }

    /* ===== BOTÃO BUY GREEN PREMIUM ===== */
    .upsell-btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 10px 14px;
        border-radius: 999px;
        border: none;

        background: linear-gradient(135deg, #16a34a, #15803d);
        color: #ffffff;

        font-weight: 900;
        font-size: 13px;
        letter-spacing: 0.4px;

        cursor: pointer;
        overflow: hidden;

        box-shadow:
            0 10px 30px rgba(22, 163, 74, 0.35),
            inset 0 0 0 1px rgba(255, 255, 255, 0.15);

        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease,
            filter 0.25s ease;
    }

    /* brilho animado */
    .upsell-btn::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg,
                transparent 35%,
                rgba(255, 255, 255, 0.35),
                transparent 65%);
        transform: translateX(-120%);
        transition: transform 0.6s ease;
    }

    /* hover */
    .upsell-btn:hover {
        transform: translateY(-3px);
        box-shadow:
            0 18px 45px rgba(22, 163, 74, 0.45),
            inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        filter: brightness(1.05);
    }

    .upsell-btn:hover::before {
        transform: translateX(120%);
    }

    /* clique */
    .upsell-btn:active {
        transform: translateY(-1px) scale(0.97);
    }

    /* foco acessível */
    .upsell-btn:focus-visible {
        outline: none;
        box-shadow:
            0 0 0 4px rgba(22, 163, 74, 0.35),
            0 18px 45px rgba(22, 163, 74, 0.45);
    }

    .upsell-btn[disabled] {
        opacity: .55;
        cursor: not-allowed;
        box-shadow: none;
    }

    .upsell-added {
        margin-top: 10px;
        font-size: 12px;
        font-weight: 800;
        color: #047857;
        background: rgba(16, 185, 129, .10);
        border: 1px solid rgba(16, 185, 129, .20);
        padding: 8px 10px;
        border-radius: 12px;
    }

    /* Responsivo */
    @media (max-width: 576px) {
        .upsell-item {
            grid-template-columns: 74px 1fr;
        }

        .upsell-img {
            width: 74px;
            height: 74px;
        }

        .upsell-row {
            flex-direction: column;
            align-items: stretch;
        }

        .upsell-btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Faz o banner ter a MESMA largura/margens do hero */
    .promo-hero-align {
        margin-left: 24px;
        margin-right: 24px;
    }

    /* No mobile, igual seu hero (que usa 12px/14px) */
    @media (max-width: 992px) {
        .promo-hero-align {
            margin-left: 14px;
            margin-right: 14px;
        }
    }

    @media (max-width: 576px) {
        .promo-hero-align {
            margin-left: 12px;
            margin-right: 12px;
        }
    }

    .promo-banner {
        display: block;
        text-decoration: none;
        color: inherit;
    }

    .promo-banner-inner {
        border-radius: 22px;
        padding: 18px 22px;
        min-height: 84px;

        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;

        /* fundo escuro premium */
        background:
            radial-gradient(circle at 25% 30%, rgba(255, 255, 255, .10), transparent 45%),
            linear-gradient(135deg, #0b0b0c, #0a0a0a);

        border: 1px solid rgba(255, 255, 255, .10);
        box-shadow: 0 24px 60px rgba(0, 0, 0, .20);
        overflow: hidden;
        position: relative;
        transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
    }

    /* brilho sutil */
    .promo-banner-inner::after {
        content: "";
        position: absolute;
        inset: -40%;
        background: linear-gradient(120deg,
                transparent 42%,
                rgba(255, 255, 255, .14),
                transparent 58%);
        transform: translateX(-60%);
        transition: transform .8s ease;
    }

    .promo-banner:hover .promo-banner-inner {
        transform: translateY(-2px);
        box-shadow: 0 32px 80px rgba(0, 0, 0, .28);
        filter: brightness(1.02);
    }

    .promo-banner:hover .promo-banner-inner::after {
        transform: translateX(60%);
    }

    .promo-banner-left {
        position: relative;
        z-index: 2;
    }

    .promo-banner-title {
        font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        font-weight: 900;
        letter-spacing: -0.6px;
        line-height: 1.0;
        color: #ffffffff;
        font-size: 22px;
        text-transform: uppercase;
    }

    .promo-highlight {
        color: #f97316;
        /* laranja tipo do print */
    }

    .promo-banner-sub {
        margin-top: 8px;
        font-size: 13px;
        color: rgba(255, 255, 255, .72);
        font-weight: 600;
    }

    .promo-banner-right {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;

        width: 54px;
        height: 54px;
        border-radius: 16px;

        background: rgba(249, 115, 22, .12);
        border: 1px solid rgba(249, 115, 22, .28);
        box-shadow: 0 16px 38px rgba(249, 115, 22, .15);
    }

    .promo-arrows {
        font-size: 22px;
        font-weight: 900;
        color: #f97316;
        letter-spacing: -2px;
        transform: translateX(1px);
        animation: promoPulse 1.6s ease-in-out infinite;
    }

    @keyframes promoPulse {

        0%,
        100% {
            transform: translateX(1px);
            opacity: .85;
        }

        50% {
            transform: translateX(6px);
            opacity: 1;
        }
    }

    /* IMPORTANTE: faz o bloco da esquerda ocupar o espaço todo */
    .promo-banner-left {
        flex: 1;
        width: 100%;
        min-width: 0;
    }

    /* DESKTOP (>=769): começo / meio / fim REAL */
    @media (min-width: 769px) {

        /* garante espaço pra centralizar */
        .promo-banner-inner {
            justify-content: space-between;
        }

        .promo-banner-left {
            display: grid;
            grid-template-columns: auto 1fr auto;
            /* começo | meio | fim */
            align-items: center;
            column-gap: 18px;
        }

        /* TÍTULO no começo */
        .promo-banner-title {
            grid-column: 1;
            margin: 0;
            display: inline-flex;
            align-items: baseline;
            gap: 6px;
            white-space: nowrap;
            font-size: 22px;
            /* mantém igual seu desktop */
        }

        /* coloca OFERTA e CTA na mesma linha (sem mexer no mobile) */
        .promo-banner-sub {
            grid-column: 2 / 4;
            margin-top: 0;
            display: contents;
            /* spans viram itens do grid */
        }

        /* OFERTA no MEIO exato */
        .promo-offer {
            grid-column: 2;
            justify-self: center;
            color: #ffffffff;

            font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            font-weight: 900;
            font-size: 22px;
            line-height: 1;
            white-space: nowrap;
            text-transform: uppercase;
        }

        /* GARANTA no FIM exato */
        .promo-cta {
            grid-column: 3;
            justify-self: end;
            color: #f97316;

            font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            font-weight: 900;
            font-size: 22px;
            line-height: 1;
            white-space: nowrap;
            text-transform: uppercase;
        }
    }

    /* responsivo */
    @media (max-width: 576px) {
        .promo-banner-inner {
            padding: 14px 16px;
            min-height: 76px;
            border-radius: 18px;
        }

        .promo-banner-title {
            font-size: 18px;
        }

        .promo-banner-right {
            width: 46px;
            height: 46px;
            border-radius: 14px;
        }

        .promo-arrows {
            font-size: 20px;
        }
    }

    /* =========================
   POR QUE ESCOLHER — BASE (DESKTOP)
========================= */
    .why-desktop {
        display: block;
    }

    .why-mobile {
        display: none;
    }

    /* até 768px: mostra só o mobile */
    @media (max-width: 768px) {
        .why-desktop {
            display: none !important;
        }

        .why-mobile {
            display: block !important;
        }
    }

    /* Wrapper alinhado com o hero */
    .why-choose-wrapper {
        margin: 40px 24px;
    }

    /* Card principal */
    .why-choose-card {
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        border-radius: 42px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 30px 90px rgba(0, 0, 0, .12);
    }

    /* TEXTO */
    .why-choose-text {
        padding: 80px 70px;
    }

    .why-choose-text h2 {
        font-size: 52px;
        font-weight: 900;
        line-height: 1.1;
        color: #0b0b0c;
        margin: 0;
    }

    .why-choose-text h2 span {
        color: #f97316;
    }

    .why-choose-text p {
        margin: 22px 0 28px;
        font-size: 18px;
        color: #000000;
        max-width: 520px;
    }

    .why-choose-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .why-choose-list li {
        margin-bottom: 14px;
        font-weight: 900;
        color: #000000;
        position: relative;
        padding-left: 28px;
    }

    .why-choose-list li::before {
        content: "✔";
        position: absolute;
        left: 0;
        color: #f97316;
        font-weight: 900;
    }

    /* IMAGEM */
    .why-choose-image {
        position: relative;
        background-image: url("https://i.ibb.co/bjsQKWxX/gggggggg.png");
        background-size: cover;
        background-position: center;
    }

    /* =========================
   TABLET GRANDE (769–992)
   (pode empilhar)
========================= */
    @media (max-width: 1025px) {
        .why-choose-card {
            grid-template-columns: 1fr;
        }

        .why-choose-text {
            padding: 48px 32px;
        }

        .why-choose-image {
            min-height: 360px;
        }

        .why-choose-image::before {
            display: none;
        }
    }

    /* =========================
   MOBILE (até 768px)
   MESMO ESTILO DO DESKTOP (BRANCO),
   porém compacto: texto esquerda + imagem direita
========================= */
    @media (max-width: 768px) {

        .why-choose-wrapper {
            margin: 14px;
        }

        .why-choose-card--mobile {
            grid-template-columns: 1.15fr .85fr;
            /* texto maior, imagem menor */
            border-radius: 26px;
            /* igual hero mobile */
            box-shadow: 0 18px 55px rgba(0, 0, 0, .10);
        }

        .why-choose-text--mobile {
            padding: 45px 16px;
        }

        .why-choose-text--mobile h2 {
            font-size: 1.45rem;
            font-weight: 900;
            line-height: 1.2;
            letter-spacing: -0.2px;
        }

        /* no mobile você pediu só a frase, sem parágrafo/lista */
        .why-mobile .why-choose-text p,
        .why-mobile .why-choose-list {
            display: none !important;
        }

        .why-choose-image--mobile {
            min-height: 180px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center right;
        }

        /* diagonal no mobile fica feia e ocupa espaço — remove */
        .why-choose-image--mobile::before {
            display: none !important;
        }
    }

    @media (max-width: 576px) {
        .why-choose-wrapper {
            margin: 12px;
        }

        .why-choose-card--mobile {
            border-radius: 22px;
        }

        .why-choose-text--mobile {
            padding: 20px 12px;
        }

        .why-choose-text--mobile h2 {
            font-size: 0.90rem;
        }

        .why-choose-image--mobile {
            min-height: 95px;
        }
    }
/* =========================
   DROPS (Seção) — PROFISSIONAL
   Texto sempre à esquerda / imagens sempre à direita
========================= */

.drops{
  margin: 24px;
  border-radius: 28px;
  background: #fff;
  box-shadow: 0 22px 60px rgba(0,0,0,.12);
  overflow: hidden;
}

/* GRID */
.drops-inner{
  margin: 0 auto;
  padding: 26px 32px;

  display: grid;
  grid-template-columns: 1.25fr .75fr; /* dá mais espaço pro texto */
  align-items: center;
  gap: 22px;

  justify-items: start; /* garante que os conteúdos ficam no início das colunas */
}

/* =========================
   TEXTO (esquerda)
========================= */
.drops-text{
  width: 100%;
  justify-self: start;
  text-align: left;
}

.drops-badge{
  display: inline-flex;
  align-items: center;
  padding: 8px 14px;
  border-radius: 999px;
  background: rgba(0,0,0,.06);
  font-size: 12px;
  font-weight: 800;
  letter-spacing: .9px;
  text-transform: uppercase;
  margin-bottom: 10px;
}

.drops-text h2{
  margin: 0;
  font-weight: 900;
  line-height: 1.10;
  letter-spacing: -0.8px;
  font-size: 2.6rem;     /* acima de 768 = grande (igual seu exemplo) */
  color: #0b0b0c;
}

.drops-text h2 span{
  color: #f97316;
}

/* Sub / frase (desktop/tablet) */
.drops-text p{
  margin: 12px 0 0;
  color: rgba(0,0,0,.70);
  font-weight: 600;
  font-size: 15px;
  line-height: 1.45;

  max-width: none; /* importante: não “encolhe” e não parece centralizado */
}

/* =========================
   IMAGENS (direita) — SEM CINZA
========================= */
.drops-images{
  justify-self: center;          /* cola a coluna das imagens na direita */
  width: 100%;

  display: flex;
  justify-content: center;  /* imagens no final à direita */
  align-items: center;
  gap: 14px;

  background: transparent !important;
}

.drops-images img{
  width: auto;
  max-height: 120px;
  object-fit: contain;

  background: transparent !important; /* garante sem “fundo cinza” */
  filter: drop-shadow(0 10px 26px rgba(0,0,0,.35));
}

/* =========================
   >= 1024px — texto continua no início
========================= */
@media (min-width: 1024px){
  .drops-inner{
    grid-template-columns: 1.95fr .95fr; /* texto ainda mais “no início” */
  }

.drops-images{
  justify-self: center;          /* cola a coluna das imagens na direita */
  width: 100%;

  display: flex;
  justify-content: center;  /* imagens no final à direita */
  align-items: center;
  gap: 22px;

  background: transparent !important;
}

.drops-images img{
  width: auto;
  max-height: 280px;
  object-fit: contain;

  background: transparent !important; /* garante sem “fundo cinza” */
  filter: drop-shadow(0 10px 26px rgba(0,0,0,.35));
}
}

/* =========================
   MOBILE/TABLET (até 768px)
   continua LADO A LADO
========================= */
@media (max-width: 1024px){
  .drops{
    margin: 12px;
    border-radius: 22px;
  }

  .drops-inner{
    padding: 18px;
    grid-template-columns: 1.35fr .65fr; /* texto maior, imagens menor */
    gap: 12px;
  }

  .drops-text h2{
    font-size: 1.15rem;
    letter-spacing: -0.2px;
    line-height: 1.15;
  }

  .drops-text p{
    font-size: 12px;
    margin-top: 8px;
  }

  .drops-cta{
    margin-top: 10px;
    padding: 10px 14px;
    font-size: 12px;
  }

  .drops-images{
    gap: 10px;
  }

  .drops-images img{
    max-height: 140px; /* menor no mobile, mas lado a lado */
  }
}

/* =========================
   até 576px — some o texto menor (p)
========================= */
@media (max-width: 576px){
  .drops-text p{
    display: none;
  }

  .drops-text h2{
    font-size: 1.10rem;
  }

  .drops-images{
    gap: 1px;
  }

  .drops-images img{
    max-height: 100px;
  }
}

/* =========================
   375px — menor ainda
========================= */
@media (max-width: 425px){
  .drops-images img{
    max-height: 80px;
  }
}

</style>

<body>
    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg navbar-floating">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#">
                <img src="https://i.ibb.co/HTy3Z90F/logogzr80px.png" alt="Logo GZR Store" class="logo-navbar">
            </a>
            <button class="navbar-toggler premium-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menu" aria-label="Abrir menu">

                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item"><a class="nav-link text-black" href="#">Início</a></li>
                    <li class="nav-item"><a class="nav-link text-black" href="#produtos">Produtos</a></li>
                    <li class="nav-item"><a class="nav-link text-black" href="#galeria">Galeria</a></li>
                    <li class="nav-item"><a class="nav-link text-black" href="#projetos">Projetos</a></li>
                    <li class="nav-item"><a class="nav-link text-black" href="#sobre">Sobre</a></li>
                    <li class="nav-item"><a class="nav-link text-black" href="#contato">Contato</a></li>
                    <li class="nav-item position-relative">
                        <button id="cartNavbarBtn"
                            class="btn btn-dark rounded-pill px-4 d-flex align-items-center gap-2" type="button"
                            onclick="openCheckoutFromNavbar()">
                            🛒
                            <span class="d-none d-md-inline">Carrinho</span>

                            <!-- CONTADOR -->
                            <span id="cartCount" class="cart-count-badge">0</span>
                        </button>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- ALERTA BONITO: CARRINHO VAZIO -->
    <div id="emptyCartAlert" class="alert-overlay">
        <div class="alert-box">
            <div class="alert-icon">🛒</div>
            <h3>Seu carrinho está vazio</h3>
            <p>Adicione um produto para continuar com a compra.</p>

            <button onclick="closeEmptyCartAlert()">
                Continuar comprando
            </button>
        </div>
    </div>

    <!-- ===== PÁGINA CHECKOUT (DENTRO DA PÁGINA) ===== -->
    <section id="checkoutPage" class="checkout-page" style="display:none;">
        <div class="container my-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Finalizar compra</h2>
                    <p class="text-muted mb-0">Preencha seus dados e finalize no WhatsApp</p>
                </div>

                <button class="btn btn-outline-dark rounded-pill px-4" type="button" onclick="backToStore()">
                    ← Voltar para a loja
                </button>
            </div>

            <div class="checkout-grid">
                <!-- ESQUERDA -->
                <div class="checkout-card">
                    <div class="checkout-card-header">
                        <h4 class="mb-0">Produto</h4>
                    </div>
                    <div class="p-3">
                        <img id="ck-product-img" class="ck-img" src="" alt="Produto">
                    </div>
                </div>

                <!-- MEIO -->
                <div class="checkout-card">
                    <div class="checkout-card-header">
                        <h4 class="mb-0">Detalhes do pedido</h4>
                        <!-- UPSELL / CROSS-SELL -->
                    </div>

                    <div class="upsell-card" id="upsellBox" aria-label="Oferta adicional">
                        <div class="upsell-head">
                            <div>
                                <h4>Você pode gostar também</h4>
                                <p>Leve junto e complete o visual. Adicione ao seu pedido com 1 clique.</p>
                            </div>
                            <span class="upsell-badge">Sugestão</span>
                        </div>
                        <div class="upsell-item">
                            <img id="upsellImg" src="" alt="Produto sugerido" class="upsell-img">
                            <div class="upsell-info">
                                <div class="upsell-title" id="upsellName">Boné</div>
                                <div class="upsell-desc" id="upsellDesc">Descrição do produto sugerido.</div>
                                <div class="upsell-row">
                                    <div class="upsell-price">
                                        <span class="upsell-price-label">Preço</span>
                                        <strong id="upsellPrice">R$ 0,00</strong>
                                    </div>
                                    <button class="upsell-btn" id="upsellAddBtn" type="button">
                                        + Adicionar ao pedido
                                    </button>
                                </div>
                                <div class="upsell-added" id="upsellAdded" hidden>
                                    ✅ Adicionado ao pedido! (o total foi atualizado)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-3">
                        <div id="ck-product-title" class="fw-bold fs-4 mb-2">Seu pedido</div>
                        <div id="ck-product-desc" class="text-muted mb-3">
                            Confira os itens do carrinho e o valor total.
                        </div>

                        <div class="ck-summary">
                            <div class="ck-row">
                                <span>Total dos produtos</span>
                                <strong id="checkout-total-page">R$ 0,00</strong>
                            </div>

                            <div class="ck-row">
                                <span>Frete selecionado</span>
                                <strong id="checkout-frete-page">—</strong>
                            </div>

                            <div class="ck-row ck-total-final">
                                <span>Total final</span>
                                <strong id="checkout-total-final-page">R$ 0,00</strong>
                            </div>
                        </div>

                        <div class="divider my-3"></div>

                        <h5 class="fw-bold mb-2">Itens</h5>
                        <div id="checkout-items-page" class="ck-items"></div>
                    </div>
                </div>

                <!-- DIREITA -->
                <div class="checkout-card">
                    <div class="checkout-card-header">
                        <h4 class="mb-0">Seus dados</h4>
                    </div>

                    <div class="p-3">
                        <div class="form-grid">
                            <div class="field">
                                <label for="cliNome">Nome</label>
                                <input id="cliNome" type="text" placeholder="Seu nome completo">
                            </div>

                            <div class="field">
                                <label for="cliEmail">Email</label>
                                <input id="cliEmail" type="email" placeholder="seuemail@email.com">
                            </div>

                            <div class="field">
                                <label for="cliTel">Telefone</label>
                                <input id="cliTel" type="tel" placeholder="(00) 00000-0000">
                            </div>

                            <div class="field">
                                <label for="cep">CEP</label>
                                <!-- REAPROVEITA O MESMO ID cep DO SEU FRETE -->
                                <input id="cep" type="text" placeholder="00000-000" maxlength="9">
                            </div>
                        </div>

                        <button class="btn btn-dark rounded-pill w-100 mt-3" type="button" onclick="calcularFrete()">
                            Calcular frete (SuperFrete)
                        </button>

                        <div id="frete-result" class="frete-result mt-3"></div>

                        <button class="btn-finish mt-3" type="button" onclick="finalizarCompraWhatsApp()">
                            Finalizar compra no WhatsApp
                        </button>

                        <p class="text-muted small mt-2 mb-0">
                            * Você será redirecionado para o WhatsApp com o pedido pronto.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="hero">
    </section>

    <!-- BANNER PROMO (abaixo do hero) -->
    <section class="promo-hero-align my-1" id="banner">
        <a href="#produtos" class="promo-banner" aria-label="Promoção: pediu, chegou">
            <div class="promo-banner-inner">
                <div class="promo-banner-left">
                    <div class="promo-banner-title">
                        <span>PEDIU,</span>
                        <span class="promo-highlight">CHEGOU</span>
                    </div>

                    <div class="promo-banner-sub">
                        <span class="promo-offer">OFERTA LIMITADA</span>
                        <span class="promo-cta">GARANTA O SEU AGORA</span>
                    </div>
                </div>
            </div>
        </a>
    </section>

<section class="drops" id="drops">
  <div class="drops-inner">

    <!-- TEXTO (esquerda) -->
    <div class="drops-text">
      <h2>
        Pedido montado,<br>
        bem embalado e<br>
        <span>pronto pra rua</span>
      </h2>

      <p>
        Seu boné vai protegido, do jeito certo, com envio rápido e seguro.
      </p>
    </div>

    <!-- IMAGENS (direita) -->
    <div class="drops-images" aria-label="Imagens do drop">
      <img src="https://i.ibb.co/0RPrYsjK/caixadepapelao1.png" alt="Boné saindo da caixa GZR">
      <img src="https://i.ibb.co/39bj06kx/caixadepapelao2.png" alt="Boné GZR saindo da caixa">
    </div>

  </div>
</section>

    <!-- ===== PRODUTOS ===== -->
    <section class="container my-5" id="produtos">
        <h2 class="text-center fw-bold display-5 mb-5">Nossos Bonés</h2>

        <div class="row g-4 justify-content-center">

            <!-- PRODUTO 1 -->
            <div class="col-md-4 col-sm-6">
                <div class="card product-card">

                    <div class="badges-top">
                        <span class="stock-badge in-stock">Em estoque</span>
                        <span class="limited-badge danger">Edição limitada</span>
                    </div>

                    <img src="https://i.ibb.co/prXH6BJR/bone2.png" class="product-img" alt="Boné Preto Premium"
                        onclick="openLightbox('https://i.ibb.co/prXH6BJR/bone2.png')">

                    <div class="card-body">
                        <h5 class="product-title">Boné Preto GZR</h5>
                        <p class="product-desc">Boné estilo Trucker, confeccionado em 100% algodão na parte frontal, com
                            rede traseira em 100% poliéster, garantindo conforto, ventilação e visual moderno para o dia
                            a dia.</p>

                        <div class="product-footer">
                            <div class="price-box">
                                <span class="old-price">R$ 119,90</span>
                                <span class="price">R$ 74,90</span>
                            </div>
                            <button class="btn-buy-green" onclick="buyNow({
                                id: 1,
                                name: 'Boné Preto GZR',
                                price: 74.90,
                                image: 'https://i.ibb.co/prXH6BJR/bone2.png',
                                desc: 'Boné estilo Trucker, confeccionado em 100% algodão na parte frontal, com rede traseira em 100% poliéster, garantindo conforto, ventilação e visual moderno para o dia a dia.'
                            })">
                                Garantir o meu
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PRODUTO 2 -->
            <div class="col-md-4 col-sm-6">
                <div class="card product-card">

                    <div class="badges-top">
                        <span class="stock-badge in-stock">Em estoque</span>
                        <span class="limited-badge danger">Edição limitada</span>
                    </div>

                    <img src="https://i.ibb.co/k6k4xY9h/bonepeixe.png" class="product-img" alt="Boné Bege Premium"
                        onclick="openLightbox('https://i.ibb.co/k6k4xY9h/bonepeixe.png')">

                    <div class="card-body">
                        <h5 class="product-title">Boné Bege Tucunaré</h5>
                        <p class="product-desc">Boné estilo Dad Hat, produzido em 100% algodão, com design clássico,
                            caimento confortável e acabamento premium, ideal para uso diário com elegância e estilo leve
                            moderno.</p>

                        <div class="product-footer">
                            <div class="price-box">
                                <span class="old-price">R$ 119,90</span>
                                <span class="price">R$ 74,90</span>
                            </div>
                            <button class="btn-buy-green" onclick="buyNow({
                                id: 2,
                                name: 'Boné Bege Tucunaré',
                                price: 74.90,
                                image: 'https://i.ibb.co/k6k4xY9h/bonepeixe.png',
                                desc: 'Boné estilo Dad Hat, produzido em 100% algodão, com design clássico, caimento confortável e acabamento premium, ideal para uso diário com elegância e estilo leve moderno.'
                            })">
                                Garantir o meu
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- POR QUE ESCOLHER — DESKTOP/TABLET GRANDE -->
    <section class="why-choose-wrapper why-desktop" id="porque">
        <div class="why-choose-card">
            <div class="why-choose-text">
                <h2>Compra rápida,<br>envio com segurança e<br><span>acabamento premium</span>
                </h2>

                <p>Você escolhe PAC ou SEDEX e acompanha tudo. Seu boné vai bem embalado e chega seguro.</p>

                <ul class="why-choose-list">
                    <li>Rastreio em todas as entregas</li>
                    <li>Embalagem protegida</li>
                    <li>Envio com qualidade</li>
                </ul>
            </div>

            <div class="why-choose-image"></div>
        </div>
    </section>

    <!-- POR QUE ESCOLHER — MOBILE (até 768px) -->
    <section class="why-choose-wrapper why-mobile" aria-label="Por que escolher — mobile">
        <div class="why-choose-card why-choose-card--mobile">
            <div class="why-choose-text why-choose-text--mobile">
                <h2>Compra rápida,<br>envio com segurança e<br><span>acabamento premium</span></h2>
            </div>

            <div class="why-choose-image why-choose-image--mobile"></div>
        </div>
    </section>

    <!-- ===== GALERIA PREMIUM ===== -->
    <section class="container my-5" id="galeria">
        <h2 class="text-center fw-bold display-6 mb-4">
            Galeria dos Bonés
        </h2>

        <!-- BOTÕES -->
        <div class="gallery-filters">
            <button class="filter-btn active" onclick="filterCaps('default', this)">Galeria</button>
            <button class="filter-btn" onclick="filterCaps('preto', this)">Boné Preto GZR</button>
            <button class="filter-btn" onclick="filterCaps('bege', this)">Boné Bege Tucunaré</button>
        </div>

        <!-- ===== LIGHTBOX TELA CHEIA ===== -->
        <div id="lightbox" class="lightbox" onclick="closeLightbox()">
            <span class="lightbox-close">&times;</span>
            <img id="lightbox-img" src="">
        </div>

        <!-- GRID -->
        <div class="gallery-grid">

            <div class="gallery-item">
                <img src="https://i.ibb.co/prXH6BJR/bone2.png" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item">
                <img src="https://i.ibb.co/k6k4xY9h/bonepeixe.png" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item">
                <img src="https://i.ibb.co/cSwysyyF/bone2-2.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item">
                <img src="https://i.ibb.co/xtfDKD8r/bone1-2.jpg" onclick="openLightbox(this.src)">
            </div>

            <!-- BONÉ PRETO (10) -->
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/prXH6BJR/bone2.png" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/Qvdsj4Nm/bone2-1.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/cSwysyyF/bone2-2.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/tT1z48H2/bone2-3.png" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/B5C8nr1F/bone2-4.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/VsphgR8/bone2-5.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/wZR9NKbf/bone2-6.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/m57DDkr6/bone2-7.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/fYyLLLjL/bone2-8.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item preto">
                <img src="https://i.ibb.co/DHW85zDN/bone2-9.jpg" onclick="openLightbox(this.src)">
            </div>

            <!-- BONÉ BEGE (10) -->
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/k6k4xY9h/bonepeixe.png" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/5xsctm7H/bone1-1.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/xtfDKD8r/bone1-2.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/7t7wQd7W/bone1-3.png" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/TxhnTkyK/bone1-4.png" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/gMSnTkxZ/bone1-5.png" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/FLKXYszJ/bone1-6.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/1tw7fg8s/bone1-7.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/zh4CJDFY/bone1-8.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/v6mcmy32/bone1-9.jpg" onclick="openLightbox(this.src)">
            </div>
            <div class="gallery-item bege">
                <img src="https://i.ibb.co/7dtmkhwS/bone1-10.jpg" onclick="openLightbox(this.src)">
            </div>
        </div>
    </section>

    <!-- ===== PROJETOS DE CARROS ===== -->
    <section class="container my-5" id="projetos">

        <h2 class="text-center fw-bold display-6 mb-4">
            Projetos Realizados
        </h2>

        <p class="text-center text-muted mb-5">
            Customizações e projetos automotivos desenvolvidos
        </p>

        <!-- BOTÃO -->
        <div class="text-center mb-5">
            <button class="projects-toggle-btn" onclick="toggleProjects()">
                Mostrar todos os projetos
            </button>
        </div>

        <!-- PROJETO -->
        <div class="project-row project-hidden">
            <!-- IMAGEM -->
            <div class="project-image" onclick="openLightbox('https://i.ibb.co/d0K338Dm/hilluxveiakkk.png')">
                <img src="https://i.ibb.co/d0K338Dm/hilluxveiakkk.png" alt="Projeto Golf GTI">
            </div>

            <!-- CONTEÚDO -->
            <div class="project-info">
                <h3>Hillux</h3>
                <p class="project-desc">
                    Projeto focado em visual esportivo e dirigibilidade,
                    mantendo a identidade original do veículo.
                </p>

                <h6>O que foi feito:</h6>
                <ul class="project-list">
                    <li>✔ Estética externa personalizada</li>
                    <li>✔ Detalhes internos</li>
                </ul>

                <div class="project-tags">
                    <span>Estética</span>
                </div>
            </div>
        </div>


        <div class="project-row reverse project-hidden">
            <!-- IMAGEM -->
            <div class="project-image" onclick="openLightbox('https://i.ibb.co/NdkhL41x/Design-sem-nome-38.png')">
                <img src="https://i.ibb.co/NdkhL41x/Design-sem-nome-38.png" alt="Projeto Golf GTI">
            </div>

            <!-- CONTEÚDO -->
            <div class="project-info">
                <h3>Jetta GLI</h3>
                <p class="project-desc">
                    Projeto focado em visual esportivo e dirigibilidade,
                    mantendo a identidade original do veículo.
                </p>

                <h6>O que foi feito:</h6>
                <ul class="project-list">
                    <li>✔ Estética externa personalizada</li>
                    <li>✔ Detalhes internos</li>
                    <li>✔ Stage 2</li>
                </ul>

                <div class="project-tags">
                    <span>Estética</span>
                    <span>Performance</span>
                </div>
            </div>
        </div>

        <div class="project-row project-hidden">
            <!-- IMAGEM -->
            <div class="project-image" onclick="openLightbox('https://i.ibb.co/twvkgkpM/Sw4preta.png')">
                <img src="https://i.ibb.co/twvkgkpM/Sw4preta.png" alt="Projeto Golf GTI">
            </div>

            <!-- CONTEÚDO -->
            <div class="project-info">
                <h3>Sw4 Diamond</h3>
                <p class="project-desc">
                    Projeto focado em visual esportivo e dirigibilidade,
                    mantendo a identidade original do veículo.
                </p>

                <h6>O que foi feito:</h6>
                <ul class="project-list">
                    <li>✔ Stage 1</li>
                </ul>

                <div class="project-tags">
                    <span>Performance</span>
                </div>
            </div>
        </div>

        <div class="project-row reverse project-hidden">
            <!-- IMAGEM -->
            <div class="project-image" onclick="openLightbox('https://i.ibb.co/whL8Pd9Z/Amarok.png')">
                <img src="https://i.ibb.co/whL8Pd9Z/Amarok.png" alt="Projeto Golf GTI">
            </div>

            <!-- CONTEÚDO -->
            <div class="project-info">
                <h3>Amarok</h3>
                <p class="project-desc">
                    Projeto focado em visual esportivo e dirigibilidade,
                    mantendo a identidade original do veículo.
                </p>

                <h6>O que foi feito:</h6>
                <ul class="project-list">
                    <li>✔ Stage 2</li>
                    <li>✔ Escape Full Inox</li>
                </ul>

                <div class="project-tags">
                    <span>Performance</span>
                </div>
            </div>
        </div>

        <div class="project-row project-hidden">
            <!-- IMAGEM -->
            <div class="project-image" onclick="openLightbox('https://i.ibb.co/zh0wyLfv/Sw4cinzaa.png')">
                <img src="https://i.ibb.co/zh0wyLfv/Sw4cinzaa.png" alt="Projeto Golf GTI">
            </div>

            <!-- CONTEÚDO -->
            <div class="project-info">
                <h3>Sw4 Platinum</h3>
                <p class="project-desc">
                    Projeto focado em visual esportivo e dirigibilidade,
                    mantendo a identidade original do veículo.
                </p>

                <h6>O que foi feito:</h6>
                <ul class="project-list">
                    <li>✔ Stage 1</li>
                </ul>

                <div class="project-tags">
                    <span>Performance</span>
                </div>
            </div>
        </div>

        <div class="project-row reverse current-project">
            <!-- IMAGEM -->
            <div class="project-image" onclick="openLightbox('https://i.ibb.co/2Y8Nrm3G/bmw.png')">
                <img src="https://i.ibb.co/2Y8Nrm3G/bmw.pngg" alt="Projeto Golf GTI">
            </div>

            <!-- CONTEÚDO -->
            <div class="project-info">
                <h3>Bmw 320i M</h3>
                <p class="project-desc">
                    Esse é o projeto da BMW 320i M. A ideia principal foi deixar ela com um visual mais
                    esportivo, mas sem perder a cara de BMW, quis focar na dirigibilidade, pra ela
                    ficar ainda mais divertida de guiar!
                </p>

                <h6>O que foi feito:</h6>
                <ul class="project-list">
                    <li>✔ Stage 2</li>
                    <li>✔ Escape Full</li>
                    <li>✔ Rodas - Em Breve</li>
                </ul>

                <div class="project-tags">
                    <span>Performance</span>
                    <span>Estética</span>
                </div>
            </div>
        </div>

        <div class="project-row project-hidden">
            <!-- IMAGEM -->
            <div class="project-image" onclick="openLightbox('https://i.ibb.co/d4thFQjz/rangerr1.png')">
                <img src="https://i.ibb.co/d4thFQjz/rangerr1.png" alt="Projeto Golf GTI">
            </div>

            <!-- CONTEÚDO -->
            <div class="project-info">
                <h3>Ranger</h3>
                <p class="project-desc">
                    Projeto focado em visual esportivo e dirigibilidade,
                    mantendo a identidade original do veículo.
                </p>

                <h6>O que foi feito:</h6>
                <ul class="project-list">
                    <li>✔ Estética externa personalizada</li>
                    <li>✔ Detalhes internos</li>
                </ul>

                <div class="project-tags">
                    <span>Estética</span>
                </div>
            </div>
        </div>

        <div class="project-row reverse project-hidden">
            <!-- IMAGEM -->
            <div class="project-image" onclick="openLightbox('https://i.ibb.co/vv6S9GSM/Hillux-GR-1.png')">
                <img src="https://i.ibb.co/vv6S9GSM/Hillux-GR-1.png" alt="Projeto Golf GTI">
            </div>

            <!-- CONTEÚDO -->
            <div class="project-info">
                <h3>Hillux GR</h3>
                <p class="project-desc">
                    Projeto focado em visual esportivo e dirigibilidade,
                    mantendo a identidade original do veículo.
                </p>

                <h6>O que foi feito:</h6>
                <ul class="project-list">
                    <li>✔ Escape Full</li>
                    <li>✔ Downpipe</li>
                    <li>✔ Remape</li>
                    <li>✔ Espaçador</li>
                    <li>✔ Pneus</li>
                    <li>✔ Rodas</li>
                    <li>✔ Estética externa personalizada</li>
                    <li>✔ Detalhes internos</li>
                </ul>

                <div class="project-tags">
                    <span>Estética</span>
                    <span>Performance</span>
                    <span>Suspensão</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SOBRE A GZR GARAGE ===== -->
    <section class="about-gzr" id="sobre">
        <div class="about-gzr-grid">

            <!-- IMAGEM ESTILO CELULAR -->
            <div class="about-gzr-phone">
                <div class="phone-frame">
                    <img src="https://i.ibb.co/JFgvzLR9/foto1.png" alt="GZR Garage lifestyle">
                </div>
            </div>

            <!-- TEXTO / HISTÓRIA -->
            <div>
                <span class="about-gzr-badge">Nossa história</span>

                <h2>
                    Como nasceu a<br>
                    <span>GZR Garage</span>
                </h2>

                <p>
                    A GZR Garage começou de forma simples, dentro da garagem,
                    unindo a paixão por carros, estilo e identidade.
                    Sempre foi mais do que estética — é sobre viver o projeto.
                </p>

                <p>
                    Com o tempo, a marca evoluiu e virou expressão de um lifestyle:
                    visual forte, cultura automotiva e produtos que representam
                    quem realmente vive isso no dia a dia.
                </p>

                <ul class="about-gzr-list">
                    <li>
                        <span>🚗</span>
                        Cultura automotiva real
                    </li>
                    <li>
                        <span>🧢</span>
                        Produtos com identidade própria
                    </li>
                    <li>
                        <span>🔥</span>
                        Marca autoral, não genérica
                    </li>
                </ul>
            </div>

        </div>
    </section>

    <!-- ===== CONTATO PREMIUM ===== -->
    <section class="contact" id="contato">
        <div class="contact-grid">

            <!-- TEXTO -->
            <div class="contact-text">
                <h2>
                    Nossas redes sociais<br>
                    <span>e canais de contato</span>
                </h2>

                <p>
                    Siga gzr.garage nas redes sociais ou entre em contato
                    pelo nosso número oficial.
                </p>
            </div>

            <!-- INFORMAÇÕES -->
            <div class="contact-info">

                <div class="contact-item">
                    <img width="48" height="48" src="https://img.icons8.com/fluency/48/instagram-new.png"
                        alt="instagram-new" />
                    <div class="contact-text-info">
                        <small>Instagram</small>
                        <a href="https://www.instagram.com/gzr.garage" target="_blank"
                            aria-label="Instagram"><strong>gzr.garage</strong></a>
                    </div>
                </div>

                <div class="contact-item">
                    <img width="48" height="48" src="https://img.icons8.com/color/48/whatsapp--v1.png"
                        alt="whatsapp--v1" />
                    <div class="contact-text-info">
                        <small>WhatsApp</small>
                        <a href="https://wa.me/5534992041115" target="_blank"
                            aria-label="Instagram"><strong>(34)992041115</strong></a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="footer-white-3col">
        <div class="footer-container">

            <div class="footer-left">
                <a href="#">
                    <img src="https://i.ibb.co/yFzZp6CD/logo60px.png" alt="GZR STORE" class="logo-img">
                </a>
                <p class="footer-tagline">Os melhores bonés estão aqui.</p>
            </div>

            <div class="footer-center">
                <h4 class="footer-title">Navegação</h4>
                <a href="#">Início</a>
                <a href="#produtos">Produtos</a>
                <a href="#galeria">Galeria</a>
                <a href="#projetos">Projetos</a>
                <a href="#sobre">Sobre</a>
                <a href="#contato">Contato</a>
            </div>

            <div class="footer-right">
                <h4 class="footer-title">Siga-nos</h4>
                <div class="social-icons-wrapper">

                    <a href="https://www.instagram.com/gzr.garage" target="_blank" class="social-icon"
                        aria-label="Instagram">
                        <img width="48" height="48" src="https://img.icons8.com/fluency/48/instagram-new.png"
                            alt="instagram-new" />
                    </a>

                    <a href="https://wa.me/5534992041115" target="_blank" class="social-icon" aria-label="WhatsApp">
                        <img width="48" height="48" src="https://img.icons8.com/color/48/whatsapp--v1.png"
                            alt="whatsapp--v1" />
                    </a>

                </div>
            </div>

        </div>
        <div class="footer-bottom">
            <p>© 2025 - Todos os direitos reservados</p>
        </div>
    </footer>

    <div id="cartModal" class="cart-modal">
        <div class="cart-box">

            <h3>Seu Carrinho</h3>

            <div id="cart-items"></div>

            <div class="cart-total">
                <span>Total</span>
                <strong id="cart-total">R$ 0,00</strong>
            </div>

            <button type="button" class="btn-checkout" onclick="openCheckout()">
                Continuar para Frete
            </button>

            <span class="cart-close" onclick="closeCart()">×</span>
        </div>
    </div>

    <div id="checkoutModal" class="cart-modal">
        <div class="cart-box">

            <h3>Resumo do Pedido</h3>

            <div id="checkout-items"></div>

            <div class="cart-total">
                <span>Total</span>
                <strong id="checkout-total">R$ 0,00</strong>
            </div>

            <div class="frete-box">
                <h4>Calcular Frete</h4>

                <input type="text" id="cep" placeholder="Digite seu CEP" maxlength="9">

                <button type="button" onclick="calcularFrete()">
                    Calcular Frete
                </button>

                <div id="frete-result"></div>

                <div class="cart-total">
                    <span>Total Final</span>
                    <strong id="checkout-total-final">R$ 0,00</strong>
                </div>

                <button type="button" class="btn-checkout" onclick="finalizarWhatsApp()">
                    Finalizar no WhatsApp
                </button>
            </div>

            <span class="cart-close" onclick="closeCheckout()">×</span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /* =========================
           RESET DA COMPRA AO RECARREGAR (F5 / CTRL+R)
        ========================= */
        (function resetOnReload() {
            const nav = performance.getEntriesByType?.("navigation")?.[0];
            const isReload =
                (nav && nav.type === "reload") ||
                (!nav && performance.navigation && performance.navigation.type === 1);

            if (!isReload) return;

            try {
                localStorage.removeItem("cart");
                sessionStorage.removeItem("freteSelecionado");
                sessionStorage.removeItem("fretes");
            } catch (e) { }

            window.fretes = { pac: 0, sedex: 0 };
            window.freteSelecionado = null;

            // fecha checkout interno
            const checkoutPage = document.getElementById("checkoutPage");
            if (checkoutPage) checkoutPage.style.display = "none";

            // volta a exibir seções da loja
            document.querySelector(".hero")?.style.setProperty("display", "flex");
            document.getElementById("produtos")?.style.setProperty("display", "");
            document.getElementById("galeria")?.style.setProperty("display", "");
            document.getElementById("projetos")?.style.setProperty("display", "");
            document.getElementById("sobre")?.style.setProperty("display", "");
            document.getElementById("banner")?.style.setProperty("display", "");
            document.getElementById("porque")?.style.setProperty("display", "");
            document.getElementById("drops")?.style.setProperty("display", "");
            document.getElementById("contato")?.style.setProperty("display", "");

            // limpa inputs checkout
            document.getElementById("cliNome") && (document.getElementById("cliNome").value = "");
            document.getElementById("cliEmail") && (document.getElementById("cliEmail").value = "");
            document.getElementById("cliTel") && (document.getElementById("cliTel").value = "");
            document.getElementById("cep") && (document.getElementById("cep").value = "");

            document.getElementById("frete-result") && (document.getElementById("frete-result").innerHTML = "");

            const setText = (id, txt) => {
                const el = document.getElementById(id);
                if (el) el.innerText = txt;
            };

            setText("checkout-total-page", "R$ 0,00");
            setText("checkout-total-final-page", "R$ 0,00");
            setText("checkout-frete-page", "—");

            window.updateCartCount?.();
            window.renderCheckoutPage?.();
        })();

        /* =========================
           NAVBAR ANCORAS FUNCIONAREM NO CHECKOUT
        ========================= */
        (function enableAnchorsFromCheckout() {
            function isCheckoutOpen() {
                const page = document.getElementById("checkoutPage");
                return page && page.style.display !== "none";
            }

            function goToHash(hash) {
                if (!hash || hash === "#") return;
                const el = document.querySelector(hash);
                if (el) el.scrollIntoView({ behavior: "smooth", block: "start" });
            }

            document.addEventListener("click", (e) => {
                const a = e.target.closest('a[href^="#"]');
                if (!a) return;

                const hash = a.getAttribute("href");

                if (isCheckoutOpen()) {
                    e.preventDefault();
                    window.backToStore?.();

                    requestAnimationFrame(() => {
                        history.pushState(null, "", hash);
                        goToHash(hash);
                    });
                }
            });
        })();

        /* =========================
           ALERTA BONITO - CARRINHO VAZIO
        ========================= */
        window.showEmptyCartAlert = function () {
            document.getElementById("emptyCartAlert")?.classList.add("show");
        };

        window.closeEmptyCartAlert = function () {
            document.getElementById("emptyCartAlert")?.classList.remove("show");
        };

        document.addEventListener("click", (e) => {
            const overlay = document.getElementById("emptyCartAlert");
            if (!overlay || !overlay.classList.contains("show")) return;
            if (e.target === overlay) window.closeEmptyCartAlert();
        });

        /* =========================
           CONTADOR + ANIMAÇÃO DO CARRINHO (NAVBAR)
        ========================= */
        window.updateCartCount = function () {
            const cart = window.getCart?.() || [];
            const badge = document.getElementById("cartCount");
            if (!badge) return;

            const totalItems = cart.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
            badge.textContent = totalItems;

            if (totalItems > 0) badge.classList.add("show");
            else badge.classList.remove("show");
        };

        window.animateCartButton = function () {
            const btn = document.getElementById("cartNavbarBtn");
            if (!btn) return;

            btn.classList.remove("cart-animate");
            void btn.offsetWidth; // reflow
            btn.classList.add("cart-animate");
        };

        /* =========================
           BOTÃO 🛒 NA NAVBAR → ABRE CHECKOUTPAGE
        ========================= */
        window.openCheckoutFromNavbar = function () {
            const cart = window.getCart?.() || [];

            if (!cart.length) {
                window.showEmptyCartAlert?.();
                return;
            }

            const page = document.getElementById("checkoutPage");
            if (!page) return;

            page.style.display = "block";

            document.querySelector(".hero")?.style.setProperty("display", "none");
            document.getElementById("produtos")?.style.setProperty("display", "none");
            document.getElementById("galeria")?.style.setProperty("display", "none");
            document.getElementById("projetos")?.style.setProperty("display", "none");
            document.getElementById("sobre")?.style.setProperty("display", "none");
            document.getElementById("banner")?.style.setProperty("display", "none");
            document.getElementById("porque")?.style.setProperty("display", "none");
            document.getElementById("drops")?.style.setProperty("display", "none");
            document.getElementById("contato")?.style.setProperty("display", "none");

            window.renderCheckoutPage?.();
            window.scrollTo({ top: 0, behavior: "smooth" });
        };

        /* =========================
           Helpers + Site Script (SEM CARRINHO MODAL ANTIGO)
        ========================= */
        (function () {
            const $ = (sel) => document.querySelector(sel);
            const $$ = (sel) => document.querySelectorAll(sel);

            /* HERO SLIDER */
            const slides = $$(".cap-slide");
            let heroIndex = 0;
            if (slides.length) {
                setInterval(() => {
                    slides[heroIndex]?.classList.remove("active");
                    heroIndex = (heroIndex + 1) % slides.length;
                    slides[heroIndex]?.classList.add("active");
                }, 6500);
            }

            /* GALERIA */
            const MAX_VISIBLE = 4;
            document.addEventListener("DOMContentLoaded", () => {
                const activeBtn = $(".filter-btn.active");
                window.filterCaps?.("default", activeBtn);
                window.updateCartCount?.();
            });

            window.filterCaps = function filterCaps(type, button) {
                const items = $$(".gallery-item");
                const buttons = $$(".filter-btn");

                buttons.forEach((btn) => btn.classList.remove("active"));
                if (button) button.classList.add("active");

                let visibleCount = 0;
                items.forEach((item) => {
                    if (type === "default") {
                        item.style.display = visibleCount < MAX_VISIBLE ? "block" : "none";
                        visibleCount++;
                        return;
                    }
                    if (type === "all") {
                        item.style.display = "block";
                        return;
                    }
                    item.style.display = item.classList.contains(type) ? "block" : "none";
                });
            };

            /* LIGHTBOX */
            window.openLightbox = function openLightbox(src) {
                const lightbox = $("#lightbox");
                const img = $("#lightbox-img");
                if (!lightbox || !img) return;

                img.src = src;
                lightbox.classList.add("show");
                document.body.style.overflow = "hidden";
            };

            window.closeLightbox = function closeLightbox() {
                const lightbox = $("#lightbox");
                if (!lightbox) return;
                lightbox.classList.remove("show");
                document.body.style.overflow = "";
            };

            /* PROJETOS */
            window.toggleProjects = function toggleProjects() {
                const hiddenProjects = $$(".project-hidden");
                const btn = $(".projects-toggle-btn");
                if (!hiddenProjects.length || !btn) return;

                const isHidden =
                    hiddenProjects[0].style.display === "" ||
                    hiddenProjects[0].style.display === "none";

                hiddenProjects.forEach((project) => {
                    project.style.display = isHidden ? "grid" : "none";
                });

                btn.textContent = isHidden
                    ? "Mostrar apenas o projeto atual"
                    : "Mostrar todos os projetos";
            };

            /* CARRINHO (Storage) */
            window.getCart = function getCart() {
                try {
                    return JSON.parse(localStorage.getItem("cart")) || [];
                } catch {
                    return [];
                }
            };

            window.saveCart = function saveCart(cart) {
                localStorage.setItem("cart", JSON.stringify(cart));
            };

            // ✅ ADD (não abre modal antigo — só anima/conta)
            window.addToCart = function addToCart(product) {
                let cart = window.getCart();
                const existing = cart.find((item) => item.id === product.id);

                if (existing) existing.quantity = (Number(existing.quantity) || 0) + 1;
                else {
                    cart.push({
                        id: product.id,
                        name: product.name,
                        image: product.image,
                        price: Number(product.price) || 0,
                        quantity: 1,
                        desc: product.desc || "",
                        shipping: product.shipping || null,
                    });
                }

                window.saveCart(cart);
                window.updateCartCount?.();
                window.animateCartButton?.();
            };

            // remove item inteiro
            window.removeItem = function removeItem(id) {
                let cart = window.getCart();
                cart = cart.filter((p) => p.id !== id);

                window.saveCart(cart);
                window.updateCartCount?.();
                window.renderCheckoutPage?.();

                if (!cart.length) {
                    window.fretes = { pac: 0, sedex: 0 };
                    window.freteSelecionado = null;
                    $("#frete-result") && ($("#frete-result").innerHTML = "");
                }
            };

            // alterar quantidade
            window.changeQty = function changeQty(id, value) {
                let cart = window.getCart();
                const item = cart.find((p) => p.id === id);
                if (!item) return;

                item.quantity = (Number(item.quantity) || 0) + value;
                if (item.quantity <= 0) cart = cart.filter((p) => p.id !== id);

                window.saveCart(cart);
                window.updateCartCount?.();
                window.renderCheckoutPage?.();

                if (!cart.length) {
                    window.fretes = { pac: 0, sedex: 0 };
                    window.freteSelecionado = null;
                    $("#frete-result") && ($("#frete-result").innerHTML = "");
                }
            };

            /* FRETE (SuperFrete) */
            const ORIGEM_CEP = "38202402";
            const DEFAULT_SHIPPING = { weight: 0.30, height: 12, width: 22, length: 22 };

            window.calcularFrete = async function () {
                const cepInput = $("#cep");
                const freteBox = $("#frete-result");
                if (!cepInput || !freteBox) return;

                const toCep = cepInput.value.replace(/\D/g, "");
                const cart = window.getCart?.() || [];

                if (toCep.length !== 8) return alert("Digite um CEP válido (8 números).");
                if (!cart.length) return alert("Seu carrinho está vazio.");

                const products = cart.map((item) => {
                    const ship = item.shipping || DEFAULT_SHIPPING;
                    return {
                        quantity: Number(item.quantity) || 1,
                        weight: Number(ship.weight) || DEFAULT_SHIPPING.weight,
                        height: Number(ship.height) || DEFAULT_SHIPPING.height,
                        width: Number(ship.width) || DEFAULT_SHIPPING.width,
                        length: Number(ship.length) || DEFAULT_SHIPPING.length,
                    };
                });

                freteBox.innerHTML = "Calculando frete...";

                const resp = await fetch("superfrete.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        from: ORIGEM_CEP,
                        to: toCep,
                        services: "1,2",
                        products,
                    }),
                });

                const data = await resp.json().catch(() => null);

                if (!resp.ok || !data?.ok) {
                    console.error("SUPERFRETE ERRO:", data);
                    freteBox.innerHTML = `
        <div style="color:#b91c1c;font-weight:800">Não foi possível calcular.</div>
        <div style="margin-top:6px;color:#334155;font-size:13px">
          ${(data?.api?.message || data?.message || "Erro desconhecido")}
        </div>
      `;
                    return;
                }

                const api = data.api;

                let lista =
                    (Array.isArray(api) ? api : null) ||
                    (Array.isArray(api?.data) ? api.data : null) ||
                    (Array.isArray(api?.results) ? api.results : null) ||
                    (Array.isArray(api?.services) ? api.services : null) ||
                    (Array.isArray(api?.data?.data) ? api.data.data : null) ||
                    (Array.isArray(api?.data?.services) ? api.data.services : null) ||
                    [];

                if (!lista.length) {
                    console.log("RETORNO SUPERFRETE (API):", api);
                    freteBox.innerHTML = `
        <div style="color:#b91c1c;font-weight:800">Sem opções de frete retornadas.</div>
        <div style="margin-top:6px;color:#334155;font-size:13px">
          Veja o Console (F12) para o retorno completo.
        </div>
      `;
                    return;
                }

                window.fretes = { pac: 0, sedex: 0 };
                window.freteSelecionado = null;

                let html = "";
                for (const s of lista) {
                    const nome = String(s.name || s.service || "").toUpperCase();
                    const pac = nome.includes("PAC");
                    const sedex = nome.includes("SEDEX");
                    if (!pac && !sedex) continue;

                    const tipo = pac ? "pac" : "sedex";
                    const price = Number(s.price ?? s.total ?? s.valor ?? 0);
                    const prazo = s.delivery_time ?? s.deadline ?? s.days ?? s.prazo ?? null;

                    if (!price || price <= 0) continue;
                    window.fretes[tipo] = price;

                    html += `
        <label style="display:block;margin-top:10px;cursor:pointer">
          <input type="radio" name="freteEscolhido" onchange="selecionarFrete('${tipo}')">
          <strong>${tipo.toUpperCase()}</strong> — R$ ${price.toFixed(2)}
          ${prazo ? `<span style="color:#64748b">(${prazo} dias)</span>` : ""}
        </label>
      `;
                }

                if (!html) {
                    freteBox.innerHTML = "A API não retornou PAC/SEDEX para esse CEP.";
                    return;
                }

                freteBox.innerHTML = html;
                window.renderCheckoutPage?.();
            };

            window.selecionarFrete = function (tipo) {
                window.freteSelecionado = tipo;
                window.renderCheckoutPage?.();
            };

            /* CHECKOUT PAGE */
            window.buyNow = function buyNow(product) {
                window.addToCart(product);
                window.openCheckoutFromNavbar(); // ✅ abre checkoutPage direto
            };

            window.backToStore = function backToStore() {
                $("#checkoutPage")?.style.setProperty("display", "none");

                document.querySelector(".hero")?.style.setProperty("display", "flex");
                $("#produtos")?.style.setProperty("display", "");
                $("#galeria")?.style.setProperty("display", "");
                $("#projetos")?.style.setProperty("display", "");
                $("#sobre")?.style.setProperty("display", "");
                $("#banner")?.style.setProperty("display", "");
                $("#porque")?.style.setProperty("display", "");
                $("#drops")?.style.setProperty("display", "");
                $("#contato")?.style.setProperty("display", "");

                window.scrollTo({ top: 0, behavior: "smooth" });
            };

            /* =========================
   UPSELL (checkoutPage) - inteligente
========================= */
            const PRODUCTS = {
                1: {
                    id: 1,
                    name: "Boné Preto GZR",
                    price: 74.90,
                    image: "https://i.ibb.co/prXH6BJR/bone2.png",
                    desc: "Boné estilo Trucker, confeccionado em 100% algodão na parte frontal, com rede traseira em 100% poliéster, garantindo conforto, ventilação e visual moderno para o dia a dia."
                },
                2: {
                    id: 2,
                    name: "Boné Bege Tucunaré",
                    price: 74.90,
                    image: "https://i.ibb.co/k6k4xY9h/bonepeixe.png",
                    desc: "Boné estilo Dad Hat, produzido em 100% algodão, com design clássico, caimento confortável e acabamento premium, ideal para uso diário com elegância."
                }
            };

            function moneyBRL(v) {
                return (Number(v) || 0).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
            }

            window.renderUpsell = function renderUpsell() {
                const cart = window.getCart?.() || [];

                const box = $("#upsellBox");
                const img = $("#upsellImg");
                const name = $("#upsellName");
                const desc = $("#upsellDesc");
                const price = $("#upsellPrice");
                const btn = $("#upsellAddBtn");
                const added = $("#upsellAdded");

                if (!box || !btn) return;

                // se carrinho vazio, não mostra upsell
                if (!cart.length) {
                    box.style.display = "none";
                    return;
                }

                const has1 = cart.some(i => Number(i.id) === 1);
                const has2 = cart.some(i => Number(i.id) === 2);

                // se já tem os 2 bonés, não faz sentido sugerir
                if (has1 && has2) {
                    box.style.display = "none";
                    return;
                }

                // escolhe o "outro"
                const suggested = has1 ? PRODUCTS[2] : PRODUCTS[1];

                // mostra e preenche
                box.style.display = "block";
                if (img) img.src = suggested.image;
                if (name) name.textContent = suggested.name;
                if (desc) desc.textContent = suggested.desc;
                if (price) price.textContent = moneyBRL(suggested.price);

                // estado do botão
                const alreadyInCart = cart.some(i => Number(i.id) === Number(suggested.id));
                if (alreadyInCart) {
                    btn.textContent = "Já está no pedido";
                    btn.disabled = true;
                    if (added) added.hidden = false;
                    return;
                } else {
                    btn.textContent = "+ Adicionar ao pedido";
                    btn.disabled = false;
                    if (added) added.hidden = true;
                }

                // evita múltiplos addEventListener duplicados
                btn.onclick = () => {
                    window.addToCart?.(suggested);
                    window.renderCheckoutPage?.();   // atualiza itens + total
                    window.renderUpsell?.();         // atualiza o upsell

                    btn.textContent = "Adicionado ✅";
                    btn.disabled = true;
                    if (added) added.hidden = false;
                };
            };

            window.renderCheckoutPage = function renderCheckoutPage() {
                const cart = window.getCart?.() || [];

                const imgEl = $("#ck-product-img");
                const titleEl = $("#ck-product-title");
                const descEl = $("#ck-product-desc");
                const itemsEl = $("#checkout-items-page");
                const totalEl = $("#checkout-total-page");
                const freteEl = $("#checkout-frete-page");
                const totalFinalEl = $("#checkout-total-final-page");

                if (!itemsEl || !totalEl || !freteEl || !totalFinalEl) return;

                if (imgEl) imgEl.src = cart[0]?.image || "";

                let totalProdutos = 0;
                itemsEl.innerHTML = "";

                cart.forEach((item) => {
                    const price = Number(item.price) || 0;
                    const qty = Number(item.quantity) || 0;
                    const sub = price * qty;
                    totalProdutos += sub;

                    itemsEl.innerHTML += `
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #f1f5f9;">
          <div style="min-width:0;flex:1;">
            <strong style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${item.name}</strong>
            <span style="color:#64748b;font-size:13px;">(${qty}x)</span>
          </div>

          <div style="display:flex;align-items:center;gap:8px;flex:0 0 auto;">
            <button type="button"
              onclick="changeQty(${item.id}, -1)"
              title="Remover 1"
              style="width:26px;height:26px;border:none;border-radius:999px;background:#0f172a;color:#fff;cursor:pointer;font-weight:800;">
              −
            </button>

            <span style="min-width:26px;text-align:center;font-weight:800;">${qty}</span>

            <button type="button"
              onclick="changeQty(${item.id}, 1)"
              title="Adicionar 1"
              style="width:26px;height:26px;border:none;border-radius:999px;background:#0f172a;color:#fff;cursor:pointer;font-weight:800;">
              +
            </button>

            <button type="button"
              onclick="removeItem(${item.id})"
              title="Excluir produto"
              style="width:26px;height:26px;border:none;border-radius:12px;background:#f1f5f9;color:#0f172a;cursor:pointer;">
              🗑
            </button>
          </div>

          <div style="flex:0 0 auto;font-weight:900;white-space:nowrap;">
            R$ ${sub.toFixed(2)}
          </div>
        </div>
      `;
                });

                if (titleEl) titleEl.textContent = cart.length ? "Seu pedido" : "Carrinho vazio";
                if (descEl) descEl.textContent = cart[0]?.desc ? cart[0].desc : "Confira os itens do carrinho e o valor total.";

                totalEl.textContent = "R$ " + totalProdutos.toFixed(2);

                const valorFrete = window.freteSelecionado ? Number(window.fretes?.[window.freteSelecionado]) || 0 : 0;
                freteEl.textContent = window.freteSelecionado
                    ? `${window.freteSelecionado.toUpperCase()} — R$ ${valorFrete.toFixed(2)}`
                    : "—";

                totalFinalEl.textContent = "R$ " + (totalProdutos + valorFrete).toFixed(2);

                window.renderUpsell?.();
            };

            window.finalizarCompraWhatsApp = function finalizarCompraWhatsApp() {
                const cart = window.getCart?.() || [];
                if (!cart.length) return alert("Seu carrinho está vazio.");

                const nome = $("#cliNome")?.value.trim();
                const email = $("#cliEmail")?.value.trim();
                const tel = $("#cliTel")?.value.trim();
                const cep = $("#cep")?.value.replace(/\D/g, "");

                if (!nome || !tel || !cep) return alert("Preencha pelo menos: Nome, Telefone e CEP.");
                if (!window.freteSelecionado) return alert("Selecione PAC ou SEDEX (e calcule o frete).");

                const freteValor = Number(window.fretes?.[window.freteSelecionado]) || 0;

                let totalProdutos = 0;
                const linhas = [];

                cart.forEach((item) => {
                    const price = Number(item.price) || 0;
                    const qty = Number(item.quantity) || 0;
                    const sub = price * qty;
                    totalProdutos += sub;
                    linhas.push(`• ${item.name} (${qty}x) - R$ ${sub.toFixed(2)}`);
                });

                const totalFinal = totalProdutos + freteValor;

                const mensagem =
                    `*Pedido GZR*\n\n` +
                    `*Cliente*\n` +
                    `• Nome: ${nome}\n` +
                    `• Email: ${email || "(não informado)"}\n` +
                    `• Telefone: ${tel}\n\n` +
                    `*Entrega*\n` +
                    `• CEP: ${cep}\n` +
                    `• Envio: ${window.freteSelecionado.toUpperCase()}\n` +
                    `• Frete: R$ ${freteValor.toFixed(2)}\n\n` +
                    `*Itens*\n${linhas.join("\n")}\n\n` +
                    `Total produtos: R$ ${totalProdutos.toFixed(2)}\n` +
                    `*Total final: R$ ${totalFinal.toFixed(2)}*`;

                window.open(`https://wa.me/5534992041115?text=${encodeURIComponent(mensagem)}`, "_blank");
            };
        })();

    </script>

</body>

</html>