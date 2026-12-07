<style>
    .white-background-div {
        min-height: 100vh !important;
    }

    .container-1 {
        width: 313px;
        height: 283px;
    }

    .flipper {
        width: 100%;
        height: 100%;
        transition: transform 1.2s;
        transform-style: preserve-3d;
    }

    .front,
    .back {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2), 0 6px 20px rgba(0, 0, 0, 0.19);
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background: #fff;
    }

    .front img {
        max-width: 90%;
        max-height: 70%;
        margin: 20px auto 0;
        display: block;
        object-fit: contain;
    }

    .flipper-container {
        perspective: 1000px;
        width: 260px;
        height: 260px;
        margin-left: 105px;
    }

    .front p {
        color: black;
        font-size: 1.3em;
        font-weight: 500;
    }

    .flipper:hover {
        transform: rotateY(180deg);
    }

    .back {
        transform: rotateY(180deg);
    }

    .back h4 {
        padding-top: 70px;
    }

    .back h4,
    .back p {
        color: #ED1943;
    }

    @media (max-width: 767px) {
        .flipper-container {
            perspective: 1000px;
            width: 260px;
            height: 260px;
            margin-left: 40px !important;
            text-align: center !important;
        }
    }

    @media (max-width: 2000px) and (min-width: 1169px) {
        .white-background-div {
            min-height: 100vh !important;
        }
    }

    @media (max-width: 1168px) and (min-width: 768px) {
        .white-background-div {
            min-height: 100vh !important;
        }
    }
</style>