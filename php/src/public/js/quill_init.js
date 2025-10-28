const options = {
  placeholder: 'Waiting for your precious content',
  theme: 'snow'
};

const quill = new Quill('#quillEditor', options);

const textarea = document.querySelector('#hiddenArea');
const form = document.querySelector("form");
document.addEventListener("DOMContentLoaded", function () {
  const quill = new Quill("#editor", {
    theme: "snow",
    placeholder: "Tulis deskripsi produk di sini...",
    modules: {
      toolbar: [
        [{ header: [1, 2, false] }],
        ["bold", "italic", "underline"],
        ["link", "image"],
        [{ list: "ordered" }, { list: "bullet" }],
        ["clean"],
      ],
    },
  });

  window.quill = quill;
});