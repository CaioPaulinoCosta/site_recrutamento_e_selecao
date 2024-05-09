<style>
  .form {
    border: 1px solid #dddddd;
    border-radius: 10px;
  }

  .conteudo {
    display: none;
}
</style>

<div class="container w-50 p-5" onload="inicializar992px()">
  <form id="meuFormulario" action="<?= $BASE_URL ?>application_process.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="type" value="create">
    <input type="hidden" name="jobs_id" value="<?= $job->id ?>">
    <div class="form pt-5 ps-5 pe-5" id="div1">
      <h2>Dados Pessoais</h2>
      <small>
        <p class="pb-3" style="border-bottom: 2px solid #dddddd;">Preencha este formulário com seus dados pessoais.</p>
      </small>
      <div class="row">
        <div class="col mt-3">
          <strong><label for="">Nome</label></strong>
          <input type="text" class="form-control" name="candidate_name" value="<?= $userData->name ?>">
        </div>
        <div class="col mt-3">
          <strong><label for="">Sobrenome</label></strong>
          <input type="text" class="form-control" name="candidate_lastname" value="<?= $userData->lastname ?>">
        </div>
      </div>
      <div class="row pb-3" style="border-bottom: 2px solid #dddddd;">
        <div class="col-6 mt-3">
          <strong><label for="">Telefone</label></strong>
          <input type="text" class="form-control" name="candidate_phone" value="<?= $userData->phone ?>">
        </div>
      </div>
      <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
        <div class="col">
          <strong><label for="">Sexo</label></strong>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="candidate_gender" value="Feminino">
            <label class="form-check-label">
              Feminino
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="candidate_gender" value="Masculino">
            <label class="form-check-label">
              Masculino
            </label>
          </div>
        </div>
      </div>
      <div class="row mt-3 pb-3 " style="border-bottom: 2px solid #dddddd;">
        <div class="col">
          <strong><label for="">Data de Nascimento</label></strong>
          <input type="date" class="form-control" name="candidate_birthday">
        </div>
        <div class="col">
          <strong><label for="">Estado Civil</label></strong>
          <select class="form-select" aria-label="Default select example" name="candidate_marial_status">
            <option value="">Selecione</option>
            <option value="Solteiro(a)">Solteiro(a)</option>
            <option value="Casado(a)">Casado(a)</option>
            <option value="Separado(a)">Separado(a)</option>
            <option value="Divorciado(a)">Divorciado(a)</option>
            <option value="Viúvo(a)">Viúvo(a)</option>
          </select>
        </div>
      </div>
      <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
        <div class="col mt-3">
          <strong><label for="">RG</label></strong>
          <input type="text" class="form-control" name="candidate_rg">
        </div>
        <div class="col mt-3">
          <strong><label for="">CPF</label></strong>
          <input type="text" class="form-control" name="candidate_cpf">
        </div>
      </div>
      <div class="row mt-3 pb-3">
        <div class="col mt-3">
          <strong><label for="">Estado</label></strong>
          <select class="form-select" aria-label="Default select example" name="candidate_state">
            <option value="">Selecione um estado</option>
            <option value="AC">Acre</option>
            <option value="AL">Alagoas</option>
            <option value="AP">Amapá</option>
            <option value="AM">Amazonas</option>
            <option value="BA">Bahia</option>
            <option value="CE">Ceará</option>
            <option value="DF">Distrito Federal</option>
            <option value="ES">Espírito Santo</option>
            <option value="GO">Goiás</option>
            <option value="MA">Maranhão</option>
            <option value="MT">Mato Grosso</option>
            <option value="MS">Mato Grosso do Sul</option>
            <option value="MG">Minas Gerais</option>
            <option value="PA">Pará</option>
            <option value="PB">Paraíba</option>
            <option value="PR">Paraná</option>
            <option value="PE">Pernambuco</option>
            <option value="PI">Piauí</option>
            <option value="RJ">Rio de Janeiro</option>
            <option value="RN">Rio Grande do Norte</option>
            <option value="RS">Rio Grande do Sul</option>
            <option value="RO">Rondônia</option>
            <option value="RR">Roraima</option>
            <option value="SC">Santa Catarina</option>
            <option value="SP">São Paulo</option>
            <option value="SE">Sergipe</option>
            <option value="TO">Tocantins</option>
          </select>
        </div>
        <div class="col mt-3">
          <strong><label for="">Cidade</label></strong>
          <input type="text" class="form-control" name="candidate_city" value="<?= $userData->adress ?>">
        </div>
        <div class="col-12 mt-3">
          <strong><label for="">Endereço</label></strong>
          <input type="text" class="form-control" name="candidate_adress">
        </div>
        <div class="row mt-3">
          <div class="col-12">
            <button type="button" class="btn btn-primary" onclick="exibirProximaDiv992px()">Próximo</button>
          </div>
        </div>
      </div>
    </div>

    <div class="form ps-5 pe-5 pt-5" id="div2" style="display: none;">
      <h2>Experiencia 01</h2>
      <small>
        <p class="pb-3" style="border-bottom: 2px solid #dddddd;">Preencha este formulário com seus dados pessoais.</p>
      </small>
      <div class="row">
        <div class="col mt-3">
          <strong><label for="">Empresa</label></strong>
          <input type="text" class="form-control" name="experience1_company">
        </div>
        <div class="col mt-3">
          <strong><label for="">Cargo</label></strong>
          <input type="text" class="form-control" name="experience1_role">
        </div>
      </div>
      <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
        <div class="col">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="experience1_status" value="Emprego Atual"  onchange="toggleContent992px(1)">
            <label class="form-check-label">
              Trabalho aqui atualmente
            </label>
          </div>
        </div>
      </div>
      <div class="row mt-3 pb-3 " style="border-bottom: 2px solid #dddddd;">
        <strong><label for="">Início</label></strong>
        <div class="col">
          <select name="experience1_start_month" id="experience1_start_month" class="form-control">
            <option value="">Selecione</option>
            <option value="Janeiro">Janeiro</option>
            <option value="Fevereiro">Fevereiro</option>
            <option value="Março">Março</option>
            <option value="Abril">Abril</option>
            <option value="Maio">Maio</option>
            <option value="Junho">Junho</option>
            <option value="Julho">Julho</option>
            <option value="Agosto">Agosto</option>
            <option value="Setembro">Setembro</option>
            <option value="Outubro">Outubro</option>
            <option value="Novembro">Novembro</option>
            <option value="Dezembro">Dezembro</option>
          </select>
        </div>
        <div class="col">
          <select name="experience1_start_year" id="experience1_start_year" class="form-control">
            <option value="">Selecione</option>
            <option value="2033">2033</option>
            <option value="2032">2032</option>
            <option value="2031">2031</option>
            <option value="2030">2030</option>
            <option value="2029">2029</option>
            <option value="2028">2028</option>
            <option value="2027">2027</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
            <option value="2021">2021</option>
            <option value="2020">2020</option>
            <option value="2019">2019</option>
            <option value="2018">2018</option>
            <option value="2017">2017</option>
            <option value="2016">2016</option>
            <option value="2015">2015</option>
            <option value="2014">2014</option>
            <option value="2013">2013</option>
            <option value="2012">2012</option>
            <option value="2011">2011</option>
            <option value="2010">2010</option>
            <option value="2009">2009</option>
            <option value="2008">2008</option>
            <option value="2007">2007</option>
            <option value="2006">2006</option>
            <option value="2005">2005</option>
            <option value="2004">2004</option>
            <option value="2003">2003</option>
            <option value="2002">2002</option>
            <option value="2001">2001</option>
            <option value="2000">2000</option>
            <option value="1999">1999</option>
            <option value="1998">1998</option>
            <option value="1997">1997</option>
            <option value="1996">1996</option>
            <option value="1995">1995</option>
            <option value="1994">1994</option>
            <option value="1993">1993</option>
            <option value="1992">1992</option>
            <option value="1991">1991</option>
            <option value="1990">1990</option>
            <option value="1989">1989</option>
            <option value="1988">1988</option>
            <option value="1987">1987</option>
            <option value="1986">1986</option>
            <option value="1985">1985</option>
            <option value="1984">1984</option>
            <option value="1983">1983</option>
            <option value="1982">1982</option>
            <option value="1981">1981</option>
            <option value="1980">1980</option>
            <option value="1979">1979</option>
            <option value="1978">1978</option>
            <option value="1977">1977</option>
          </select>
        </div>
      </div>
      <div class="row mt-3 pb-3" id="conteudo1" style="border-bottom: 2px solid #dddddd;">
        <strong><label for="">Fim</label></strong>
        <div class="col">
          <select name="experience1_start_month" id="experience1_end_month" class="form-control">
            <option value="">Selecione</option>
            <option value="Janeiro">Janeiro</option>
            <option value="Fevereiro">Fevereiro</option>
            <option value="Março">Março</option>
            <option value="Abril">Abril</option>
            <option value="Maio">Maio</option>
            <option value="Junho">Junho</option>
            <option value="Julho">Julho</option>
            <option value="Agosto">Agosto</option>
            <option value="Setembro">Setembro</option>
            <option value="Outubro">Outubro</option>
            <option value="Novembro">Novembro</option>
            <option value="Dezembro">Dezembro</option>
          </select>
        </div>
        <div class="col">
          <select name="experience1_start_year" id="experience1_end_year" class="form-control">
            <option value="">Selecione</option>
            <option value="2033">2033</option>
            <option value="2032">2032</option>
            <option value="2031">2031</option>
            <option value="2030">2030</option>
            <option value="2029">2029</option>
            <option value="2028">2028</option>
            <option value="2027">2027</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
            <option value="2021">2021</option>
            <option value="2020">2020</option>
            <option value="2019">2019</option>
            <option value="2018">2018</option>
            <option value="2017">2017</option>
            <option value="2016">2016</option>
            <option value="2015">2015</option>
            <option value="2014">2014</option>
            <option value="2013">2013</option>
            <option value="2012">2012</option>
            <option value="2011">2011</option>
            <option value="2010">2010</option>
            <option value="2009">2009</option>
            <option value="2008">2008</option>
            <option value="2007">2007</option>
            <option value="2006">2006</option>
            <option value="2005">2005</option>
            <option value="2004">2004</option>
            <option value="2003">2003</option>
            <option value="2002">2002</option>
            <option value="2001">2001</option>
            <option value="2000">2000</option>
            <option value="1999">1999</option>
            <option value="1998">1998</option>
            <option value="1997">1997</option>
            <option value="1996">1996</option>
            <option value="1995">1995</option>
            <option value="1994">1994</option>
            <option value="1993">1993</option>
            <option value="1992">1992</option>
            <option value="1991">1991</option>
            <option value="1990">1990</option>
            <option value="1989">1989</option>
            <option value="1988">1988</option>
            <option value="1987">1987</option>
            <option value="1986">1986</option>
            <option value="1985">1985</option>
            <option value="1984">1984</option>
            <option value="1983">1983</option>
            <option value="1982">1982</option>
            <option value="1981">1981</option>
            <option value="1980">1980</option>
            <option value="1979">1979</option>
            <option value="1978">1978</option>
            <option value="1977">1977</option>
          </select>
        </div>
      </div>
      <div class="row mt-3 pb-3">
        <div class="col">
          <strong><label for="candidate_name">Descreva suas funções nesta vaga</label></strong>
          <textarea class="form-control w-75" name="experience1_description" id="" cols="10" rows="5"></textarea>
        </div>
        <div class="row mt-3">
          <div class="col-12">
            <button type="button" class="btn btn-primary" onclick="exibirDivAnterior992x()">Voltar</button>
            <button type="button" class="btn btn-primary" onclick="exibirProximaDiv992px()">Próximo</button>
          </div>
        </div>
      </div>
    </div>

    <div class="form ps-5 pe-5 pt-5" id="div3" style="display: none;">
      <h2>Experiencia 02</h2>
      <small>
        <p class="pb-3" style="border-bottom: 2px solid #dddddd;">Preencha este formulário com seus dados pessoais.</p>
      </small>
      <div class="row">
        <div class="col mt-3">
          <strong><label for="">Empresa</label></strong>
          <input type="text" class="form-control" name="experience2_company">
        </div>
        <div class="col mt-3">
          <strong><label for="">Cargo</label></strong>
          <input type="text" class="form-control" name="experience2_role">
        </div>
      </div>
      <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
        <div class="col">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="experience2_status" value="Emprego Atual"  onchange="toggleContent992px(2)">
            <label class="form-check-label">
              Trabalho aqui atualmente
            </label>
          </div>
        </div>
      </div>
      <div class="row mt-3 pb-3 " style="border-bottom: 2px solid #dddddd;">
        <strong><label for="">Início</label></strong>
        <div class="col">
          <select name="experience2_start_month" id="experience2_start_month" class="form-control">
            <option value="">Selecione</option>
            <option value="Janeiro">Janeiro</option>
            <option value="Fevereiro">Fevereiro</option>
            <option value="Março">Março</option>
            <option value="Abril">Abril</option>
            <option value="Maio">Maio</option>
            <option value="Junho">Junho</option>
            <option value="Julho">Julho</option>
            <option value="Agosto">Agosto</option>
            <option value="Setembro">Setembro</option>
            <option value="Outubro">Outubro</option>
            <option value="Novembro">Novembro</option>
            <option value="Dezembro">Dezembro</option>
          </select>
        </div>
        <div class="col">
          <select name="experience2_start_year" id="experience2_start_year" class="form-control">
            <option value="">Selecione</option>
            <option value="2033">2033</option>
            <option value="2032">2032</option>
            <option value="2031">2031</option>
            <option value="2030">2030</option>
            <option value="2029">2029</option>
            <option value="2028">2028</option>
            <option value="2027">2027</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
            <option value="2021">2021</option>
            <option value="2020">2020</option>
            <option value="2019">2019</option>
            <option value="2018">2018</option>
            <option value="2017">2017</option>
            <option value="2016">2016</option>
            <option value="2015">2015</option>
            <option value="2014">2014</option>
            <option value="2013">2013</option>
            <option value="2012">2012</option>
            <option value="2011">2011</option>
            <option value="2010">2010</option>
            <option value="2009">2009</option>
            <option value="2008">2008</option>
            <option value="2007">2007</option>
            <option value="2006">2006</option>
            <option value="2005">2005</option>
            <option value="2004">2004</option>
            <option value="2003">2003</option>
            <option value="2002">2002</option>
            <option value="2001">2001</option>
            <option value="2000">2000</option>
            <option value="1999">1999</option>
            <option value="1998">1998</option>
            <option value="1997">1997</option>
            <option value="1996">1996</option>
            <option value="1995">1995</option>
            <option value="1994">1994</option>
            <option value="1993">1993</option>
            <option value="1992">1992</option>
            <option value="1991">1991</option>
            <option value="1990">1990</option>
            <option value="1989">1989</option>
            <option value="1988">1988</option>
            <option value="1987">1987</option>
            <option value="1986">1986</option>
            <option value="1985">1985</option>
            <option value="1984">1984</option>
            <option value="1983">1983</option>
            <option value="1982">1982</option>
            <option value="1981">1981</option>
            <option value="1980">1980</option>
            <option value="1979">1979</option>
            <option value="1978">1978</option>
            <option value="1977">1977</option>
          </select>
        </div>
      </div>
      <div class="row mt-3 pb-3" id="conteudo2" style="border-bottom: 2px solid #dddddd;">
        <strong><label for="">Fim</label></strong>
        <div class="col">
          <select name="experience2_end_month" id="experience2_end_month" class="form-control">
            <option value="">Selecione</option>
            <option value="Janeiro">Janeiro</option>
            <option value="Fevereiro">Fevereiro</option>
            <option value="Março">Março</option>
            <option value="Abril">Abril</option>
            <option value="Maio">Maio</option>
            <option value="Junho">Junho</option>
            <option value="Julho">Julho</option>
            <option value="Agosto">Agosto</option>
            <option value="Setembro">Setembro</option>
            <option value="Outubro">Outubro</option>
            <option value="Novembro">Novembro</option>
            <option value="Dezembro">Dezembro</option>
          </select>
        </div>
        <div class="col">
          <select name="experience2_end_year" id="experience2_end_year" class="form-control">
            <option value="">Selecione</option>
            <option value="2033">2033</option>
            <option value="2032">2032</option>
            <option value="2031">2031</option>
            <option value="2030">2030</option>
            <option value="2029">2029</option>
            <option value="2028">2028</option>
            <option value="2027">2027</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
            <option value="2021">2021</option>
            <option value="2020">2020</option>
            <option value="2019">2019</option>
            <option value="2018">2018</option>
            <option value="2017">2017</option>
            <option value="2016">2016</option>
            <option value="2015">2015</option>
            <option value="2014">2014</option>
            <option value="2013">2013</option>
            <option value="2012">2012</option>
            <option value="2011">2011</option>
            <option value="2010">2010</option>
            <option value="2009">2009</option>
            <option value="2008">2008</option>
            <option value="2007">2007</option>
            <option value="2006">2006</option>
            <option value="2005">2005</option>
            <option value="2004">2004</option>
            <option value="2003">2003</option>
            <option value="2002">2002</option>
            <option value="2001">2001</option>
            <option value="2000">2000</option>
            <option value="1999">1999</option>
            <option value="1998">1998</option>
            <option value="1997">1997</option>
            <option value="1996">1996</option>
            <option value="1995">1995</option>
            <option value="1994">1994</option>
            <option value="1993">1993</option>
            <option value="1992">1992</option>
            <option value="1991">1991</option>
            <option value="1990">1990</option>
            <option value="1989">1989</option>
            <option value="1988">1988</option>
            <option value="1987">1987</option>
            <option value="1986">1986</option>
            <option value="1985">1985</option>
            <option value="1984">1984</option>
            <option value="1983">1983</option>
            <option value="1982">1982</option>
            <option value="1981">1981</option>
            <option value="1980">1980</option>
            <option value="1979">1979</option>
            <option value="1978">1978</option>
            <option value="1977">1977</option>
          </select>
        </div>
      </div>
      <div class="row mt-3 pb-3">
        <div class="col">
          <strong><label for="candidate_name">Descreva suas funções nesta vaga</label></strong>
          <textarea class="form-control w-75" name="experience2_description" id="" cols="10" rows="5"></textarea>
        </div>
        <div class="row mt-3">
          <div class="col-12">
            <button type="button" class="btn btn-primary" onclick="exibirDivAnterior992x()">Voltar</button>
            <button type="button" class="btn btn-primary" onclick="exibirProximaDiv992px()">Próximo</button>
          </div>
        </div>
      </div>
    </div>

    <div class="form ps-5 pe-5 pt-5" id="div4" style="display: none;">
      <h2>Experiencia 03</h2>
      <small>
        <p class="pb-3" style="border-bottom: 2px solid #dddddd;">Preencha este formulário com seus dados pessoais.</p>
      </small>
      <div class="row">
        <div class="col mt-3">
          <strong><label for="">Empresa</label></strong>
          <input type="text" class="form-control" name="experience3_company">
        </div>
        <div class="col mt-3">
          <strong><label for="">Cargo</label></strong>
          <input type="text" class="form-control" name="experience3_role">
        </div>
      </div>
      <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
        <div class="col">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="experience3_status" value="Emprego Atual"  onchange="toggleContent992px(3)">
            <label class="form-check-label">
              Trabalho aqui atualmente
            </label>
          </div>
        </div>
      </div>
      <div class="row mt-3 pb-3 " style="border-bottom: 2px solid #dddddd;">
        <strong><label for="">Início</label></strong>
        <div class="col">
          <select name="experience3_start_month" id="experience3_start_month" class="form-control">
            <option value="">Selecione</option>
            <option value="Janeiro">Janeiro</option>
            <option value="Fevereiro">Fevereiro</option>
            <option value="Março">Março</option>
            <option value="Abril">Abril</option>
            <option value="Maio">Maio</option>
            <option value="Junho">Junho</option>
            <option value="Julho">Julho</option>
            <option value="Agosto">Agosto</option>
            <option value="Setembro">Setembro</option>
            <option value="Outubro">Outubro</option>
            <option value="Novembro">Novembro</option>
            <option value="Dezembro">Dezembro</option>
          </select>
        </div>
        <div class="col">
          <select name="experience3_start_year" id="experience3_start_year" class="form-control">
            <option value="">Selecione</option>
            <option value="2033">2033</option>
            <option value="2032">2032</option>
            <option value="2031">2031</option>
            <option value="2030">2030</option>
            <option value="2029">2029</option>
            <option value="2028">2028</option>
            <option value="2027">2027</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
            <option value="2021">2021</option>
            <option value="2020">2020</option>
            <option value="2019">2019</option>
            <option value="2018">2018</option>
            <option value="2017">2017</option>
            <option value="2016">2016</option>
            <option value="2015">2015</option>
            <option value="2014">2014</option>
            <option value="2013">2013</option>
            <option value="2012">2012</option>
            <option value="2011">2011</option>
            <option value="2010">2010</option>
            <option value="2009">2009</option>
            <option value="2008">2008</option>
            <option value="2007">2007</option>
            <option value="2006">2006</option>
            <option value="2005">2005</option>
            <option value="2004">2004</option>
            <option value="2003">2003</option>
            <option value="2002">2002</option>
            <option value="2001">2001</option>
            <option value="2000">2000</option>
            <option value="1999">1999</option>
            <option value="1998">1998</option>
            <option value="1997">1997</option>
            <option value="1996">1996</option>
            <option value="1995">1995</option>
            <option value="1994">1994</option>
            <option value="1993">1993</option>
            <option value="1992">1992</option>
            <option value="1991">1991</option>
            <option value="1990">1990</option>
            <option value="1989">1989</option>
            <option value="1988">1988</option>
            <option value="1987">1987</option>
            <option value="1986">1986</option>
            <option value="1985">1985</option>
            <option value="1984">1984</option>
            <option value="1983">1983</option>
            <option value="1982">1982</option>
            <option value="1981">1981</option>
            <option value="1980">1980</option>
            <option value="1979">1979</option>
            <option value="1978">1978</option>
            <option value="1977">1977</option>
          </select>
        </div>
      </div>
      <div class="row mt-3 pb-3" id="conteudo3" style="border-bottom: 2px solid #dddddd;">
        <strong><label for="">Fim</label></strong>
        <div class="col">
          <select name="experience3_end_month" id="experience3_end_month" class="form-control">
            <option value="">Selecione</option>
            <option value="Janeiro">Janeiro</option>
            <option value="Fevereiro">Fevereiro</option>
            <option value="Março">Março</option>
            <option value="Abril">Abril</option>
            <option value="Maio">Maio</option>
            <option value="Junho">Junho</option>
            <option value="Julho">Julho</option>
            <option value="Agosto">Agosto</option>
            <option value="Setembro">Setembro</option>
            <option value="Outubro">Outubro</option>
            <option value="Novembro">Novembro</option>
            <option value="Dezembro">Dezembro</option>
          </select>
        </div>
        <div class="col">
          <select name="experience3_end_year" id="experience3_end_year" class="form-control">
            <option value="">Selecione</option>
            <option value="2033">2033</option>
            <option value="2032">2032</option>
            <option value="2031">2031</option>
            <option value="2030">2030</option>
            <option value="2029">2029</option>
            <option value="2028">2028</option>
            <option value="2027">2027</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
            <option value="2021">2021</option>
            <option value="2020">2020</option>
            <option value="2019">2019</option>
            <option value="2018">2018</option>
            <option value="2017">2017</option>
            <option value="2016">2016</option>
            <option value="2015">2015</option>
            <option value="2014">2014</option>
            <option value="2013">2013</option>
            <option value="2012">2012</option>
            <option value="2011">2011</option>
            <option value="2010">2010</option>
            <option value="2009">2009</option>
            <option value="2008">2008</option>
            <option value="2007">2007</option>
            <option value="2006">2006</option>
            <option value="2005">2005</option>
            <option value="2004">2004</option>
            <option value="2003">2003</option>
            <option value="2002">2002</option>
            <option value="2001">2001</option>
            <option value="2000">2000</option>
            <option value="1999">1999</option>
            <option value="1998">1998</option>
            <option value="1997">1997</option>
            <option value="1996">1996</option>
            <option value="1995">1995</option>
            <option value="1994">1994</option>
            <option value="1993">1993</option>
            <option value="1992">1992</option>
            <option value="1991">1991</option>
            <option value="1990">1990</option>
            <option value="1989">1989</option>
            <option value="1988">1988</option>
            <option value="1987">1987</option>
            <option value="1986">1986</option>
            <option value="1985">1985</option>
            <option value="1984">1984</option>
            <option value="1983">1983</option>
            <option value="1982">1982</option>
            <option value="1981">1981</option>
            <option value="1980">1980</option>
            <option value="1979">1979</option>
            <option value="1978">1978</option>
            <option value="1977">1977</option>
          </select>
        </div>
      </div>
      <div class="row mt-3 pb-3">
        <div class="col">
          <strong><label for="candidate_name">Descreva suas funções nesta vaga</label></strong>
          <textarea class="form-control w-75" name="experience3_description" id="" cols="10" rows="5"></textarea>
        </div>
        <div class="col-12 mt-3">
          <strong><label for="candidate_name">Para fornecer mais detalhes sobre você e sua carreira, por favor, envie seu currículo</label></strong>
          <div class="col">
            <input type="file" name="pdf_file" id="image" class="application-hide-file">
            <button type="button" class="btn btn-outline-secondary mt-3" id="file-button"><label for="image">Procure um arquivo</label></button>
          </div>
        </div>
        <div class="row mt-3">
          <div class="col-12">
            <button type="button" class="btn btn-primary" onclick="exibirDivAnterior992x()">Voltar</button>
            <button type="submit" class="btn btn-success">Enviar Candidatura</button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
  var divAtual992x = 1;
  var divsDesordenadas992px = [4, 2, 3, 1];

  function inicializar992px() {
    document.getElementById('div1').style.display = 'block';
  }

  function exibirProximaDiv992px() {
    var proximaDiv992px = divAtual992x + 1;
    if (proximaDiv992px <= 4) {
      document.getElementById('div' + divAtual992x).style.display = 'none';
      document.getElementById('div' + proximaDiv992px).style.display = 'block';
      divAtual992x = proximaDiv992px;
    }
  }

  function exibirDivAnterior992x() {
    var divAnterior992px = divAtual992x - 1;
    if (divAnterior992px >= 1) {
      document.getElementById('div' + divAtual992x).style.display = 'none';
      document.getElementById('div' + divAnterior992px).style.display = 'block';
      divAtual992x = divAnterior992px;
    }
  }

  function toggleContent992px(divNumber) {
  var checkbox = document.getElementById("experience" + divNumber + "_status");
  var conteudo = document.getElementById("conteudo" + divNumber);

  if (checkbox.checked) {
    conteudo.style.display = "none";
  } else {
    conteudo.style.display = "block";
  }
}

</script>