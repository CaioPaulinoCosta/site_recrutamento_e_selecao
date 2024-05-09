<style>
      .content-index992px {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.5s ease-in, transform 0.5s ease-in;
}

.content-index992px.show992px {
    opacity: 1;
    transform: translateY(0);
}
</style>

<div class="container">
    <div class="row p-5 w-75 content-index992px initial-transition">
        <div class="col-12">
            <h2 class="bold">Descubra o Processo de Recrutamento e Seleção com Patrícia Paulino</h2>
            <p>Você já se perguntou como funciona o processo de recrutamento e seleção liderado por Patrícia Paulino? Nessa sessão, vamos explorar os passos fundamentais que Patrícia utiliza para encontrar os melhores talentos para as posições em sua empresa. Através de uma abordagem centrada no candidato e em técnicas inovadoras, Patrícia Paulino tem se destacado no cenário do recrutamento, e aqui estão os principais insights do seu processo</p>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <h2>Definições</h2>
                <p>Em colaboração com o cliente, realizamos as seguintes definições:

                   <li>Cargos a serem preenchidos e suas respectivas atribuições.</li> 
                   <li>Condições das ofertas de trabalho.</li>
                   <li>Perfis dos candidatos ideais, incluindo suas competências.</li>
                   <li class="mb-3">Prazos para as contratações.</li>

                    Dessa forma, garantimos um processo mais eficiente e alinhado com as necessidades da empresa, buscando sempre encontrar os candidatos mais qualificados dentro dos prazos estabelecidos.</p>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <h2>Divulgação de Oportunidades de Emprego</h2>
                <p>A divulgação das oportunidades de emprego pode ocorrer de forma interna, permitindo que os colaboradores da empresa se candidatem às vagas, externa, visando a captação de talentos fora da empresa, ou de forma mista, abrindo a possibilidade para candidaturas internas e externas.</p>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <h2>Recebimento e Análise de Currículos</h2>
                <p>Nós recebemos com atenção todas as aplicações dos candidatos e analisamos os currículos individualmente - um processo que demanda tempo e dedicação por parte de nossa equipe de Recursos Humanos.</p>
            </div>
        </div>
        <div class="row mb-3 content-index992px">
            <div class="col-12">
                <h2>Processo de Validação</h2>
                <p>Após a seleção dos candidatos, realizamos contato telefônico para confirmar as informações do currículo, bem como validar suas competências e interesse nas vagas disponíveis. Este procedimento visa garantir que os candidatos escolhidos estejam alinhados com os requisitos do cargo e demonstra nosso compromisso em encontrar profissionais qualificados para preencher as vagas em aberto.</p>
            </div>
        </div>
        <div class="row mb-3 content-index992px">
            <div class="col-12">
                <h2>Processo Seletivo</h2>
                <p>No nosso processo seletivo, utilizamos diversas abordagens para avaliar os candidatos, garantindo uma seleção mais abrangente e precisa. Nossas etapas de avaliação incluem:

                <li><span class="bold me-1">Entrevistas por competências:</span>Realizamos entrevistas detalhadas que se concentram nas habilidades e experiências relevantes dos candidatos. Isso nos permite entender como eles lidam com situações reais no ambiente de trabalho.</li>
                <li><span class="bold me-1">Dinâmicas de grupo:</span>Promovemos dinâmicas em grupo, onde os candidatos podem demonstrar suas habilidades de trabalho em equipe, comunicação e resolução de problemas. Essas atividades proporcionam uma visão mais ampla sobre as capacidades dos participantes.</li>
                <li class="mb-3"><span class="bold me-1">Provas de conhecimento específico:</span>Para garantir que os candidatos possuam o conhecimento técnico necessário para a função, aplicamos provas específicas relacionadas ao campo de atuação.</li>

                Acreditamos que essa combinação de avaliações nos ajuda a selecionar os candidatos mais adequados para integrar nossa equipe e contribuir para o sucesso da empresa. Valorizamos a diversidade e estamos comprometidos em oferecer oportunidades justas a todos os candidatos qualificados.
                </p>
            </div>
        </div>
        <div class="row mb-3 content-index992px">
            <div class="col-12">
                <h2>Processo de Contratação</h2>
                <p>Após a seleção do candidato ideal, procederemos com a assinatura do contrato de trabalho e o processo de integração (onboarding). Para os candidatos que não forem selecionados, entraremos em contato para informá-los sobre o encerramento do processo seletivo. Agradecemos a todos os participantes pelo interesse e dedicação ao longo desse processo.</p>
            </div>
        </div>
        <div class="row mb-3 content-index992px">
            <div class="col-12">
                <h2>Relatório</h2>
                <p>Elaboração e entrega de um relatório final à contratante, contendo dados e informações relevantes sobre o processo de recrutamento e seleção conduzido.</p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var reveals = document.querySelectorAll('.content-index992px');
        var windowHeight = window.innerHeight;
        var scrollDirection = 0;
        var prevScrollY = window.pageYOffset;

        window.addEventListener('scroll', revealContent);

        function revealContent() {
            var currentScrollY = window.pageYOffset;

            if (currentScrollY > prevScrollY) {
                scrollDirection = 1; // Scroll para baixo
            } else {
                scrollDirection = -1; // Scroll para cima
            }

            prevScrollY = currentScrollY;

            for (var i = 0; i < reveals.length; i++) {
                var revealTop = reveals[i].getBoundingClientRect().top;
                var revealPoint = 50;

                if (scrollDirection === 1 && revealTop < windowHeight - revealPoint) {
                    reveals[i].classList.add('show992px');
                } else if (scrollDirection === -1 && revealTop > windowHeight - revealPoint) {
                    reveals[i].classList.remove('show992px');
                }
            }
        }

        // Transição inicial ao carregar a página
        reveals[0].classList.add('show992px');
        reveals[0].classList.remove('initial-transition');

        revealContent();
    });
</script>
