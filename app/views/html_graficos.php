

    <!-- Gráfico -->
    <section id="grafico" class="chart-container">
        <div class="container">
            <h2 class="text-center text-font mt-5">
                <ul class="simbolo-point">
                    <li><strong>Gráfico</strong></li>

                </ul>
            </h2>

            <div class="date-enviar">
                <label for="data1">De:</label>
                <input type="date" id="data1" class="p-data">
                <label for="data2">Até:</label>
                <input type="date" id="data2" class="p-data">
                <input type="submit" value="filtrar" class="botao-filtrar">
            </div>

            <div class="grafic" id="curve_chart" style="width: 100%; height: 500px;"></div>
            </div>
    </section>

    <!-- Chart.js -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Year', 'Sales', 'Expenses'],
          ['2004',  1000,      400],
          ['2005',  1170,      460],
          ['2006',  660,       1120],
          ['2007',  1030,      540]
        ]);

        var options = {
          title: 'Company Performance',
          curveType: 'function',
          legend: { position: 'bottom' },
          width: '100%', // Ajusta a largura para ser responsiva
          height: '100%', // Ajusta a altura para ser responsiva
          chartArea: { width: '80%', height: '70%' }, // Ajusta a área do gráfico
          vAxis: { 
            viewWindow: {
              min: 0  // Garante que o eixo y comece do zero
            }
          }
        };

        var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));

        chart.draw(data, options);
      }

      window.addEventListener('resize', drawChart);
    </script>