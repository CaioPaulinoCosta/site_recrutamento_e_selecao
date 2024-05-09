// Função para exibir a imagem selecionada
function previewImage() {
  var fileInput = document.getElementById('jobImage');
  var imagePreview = document.getElementById('image-preview');

  // Verifica se um arquivo foi selecionado
  if (fileInput.files && fileInput.files[0]) {
    var reader = new FileReader();

    // Define a função de retorno de chamada quando a imagem estiver carregada
    reader.onload = function(e) {
      imagePreview.src = e.target.result;
    }

    // Carrega o arquivo selecionado como um URL de dados
    reader.readAsDataURL(fileInput.files[0]);
  } else {
    // Se nenhum arquivo for selecionado, exibe a imagem padrão
    imagePreview.src = 'imgs/job_cover.jpg';
  }
}

// Adicione um ouvinte de eventos para o campo de entrada de arquivo
document.getElementById('jobImage').addEventListener('change', previewImage);

// Carrega a imagem padrão quando a página é carregada
window.addEventListener('DOMContentLoaded', function() {
  var imagePreview = document.getElementById('image-preview');
  imagePreview.src = 'imgs/job_cover.jpg';
});


