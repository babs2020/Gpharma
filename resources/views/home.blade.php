@extends('layouts.app')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Tableau de Bord</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Accueil</a></li>
          <li class="breadcrumb-item active">Tableau de Bord</li>
        </ol>
      </nav>
    </div><!-- Fin Titre de Page -->

    <section class="section dashboard">
      <div class="row">

        <!-- Colonnes gauche -->
        <div class="col-lg-8">
          <div class="row">

            <!-- Carte Ventes -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filtrer</h6>
                    </li>
                    <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                    <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                    <li><a class="dropdown-item" href="#">Cette Année</a></li>
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">Ventes <span>| Aujourd'hui</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-cart"></i>
                    </div>
                    <div class="ps-3">
                      <h6>145</h6>
                      <span class="text-success small pt-1 fw-bold">12%</span>
                      <span class="text-muted small pt-2 ps-1">augmentation</span>
                    </div>
                  </div>
                </div>

              </div>
            </div><!-- Fin Carte Ventes -->

            <!-- Carte Chiffre d'affaires -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filtrer</h6>
                    </li>
                    <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                    <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                    <li><a class="dropdown-item" href="#">Cette Année</a></li>
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">Chiffre d'affaires <span>| Ce Mois</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="ps-3">
                      <h6>3 264 FCFA</h6>
                      <span class="text-success small pt-1 fw-bold">8%</span>
                      <span class="text-muted small pt-2 ps-1">augmentation</span>
                    </div>
                  </div>
                </div>

              </div>
            </div><!-- Fin Carte Chiffre d'affaires -->

            <!-- Carte Fournisseurs -->
            <div class="col-xxl-4 col-xl-12">
              <div class="card info-card customers-card">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filtrer</h6>
                    </li>
                    <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                    <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                    <li><a class="dropdown-item" href="#">Cette Année</a></li>
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">Fournisseurs <span>| Cette Année</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                      <h6>1 244</h6>
                      <span class="text-danger small pt-1 fw-bold">12%</span>
                      <span class="text-muted small pt-2 ps-1">diminution</span>
                    </div>
                  </div>

                </div>
              </div>
            </div><!-- Fin Carte Fournisseurs -->

            <!-- Rapports -->
            <div class="col-12">
              <div class="card">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filtrer</h6>
                    </li>
                    <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                    <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                    <li><a class="dropdown-item" href="#">Cette Année</a></li>
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">Rapports <span>/ Aujourd'hui</span></h5>

                  <!-- Graphique en courbes -->
                  <div id="reportsChart"></div>

                  <script>
                    document.addEventListener("DOMContentLoaded", () => {
                      new ApexCharts(document.querySelector("#reportsChart"), {
                        series: [{
                          name: 'Ventes',
                          data: [31, 40, 28, 51, 42, 82, 56],
                        }, {
                          name: 'Chiffre d\'affaires',
                          data: [11, 32, 45, 32, 34, 52, 41]
                        }, {
                          name: 'Fournisseurs',
                          data: [15, 11, 32, 18, 9, 24, 11]
                        }],
                        chart: {
                          height: 350,
                          type: 'area',
                          toolbar: { show: false },
                        },
                        markers: { size: 4 },
                        colors: ['#4154f1', '#2eca6a', '#ff771d'],
                        fill: {
                          type: "gradient",
                          gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.3,
                            opacityTo: 0.4,
                            stops: [0, 90, 100]
                          }
                        },
                        dataLabels: { enabled: false },
                        stroke: { curve: 'smooth', width: 2 },
                        xaxis: {
                          type: 'datetime',
                          categories: [
                            "2018-09-19T00:00:00.000Z",
                            "2018-09-19T01:30:00.000Z",
                            "2018-09-19T02:30:00.000Z",
                            "2018-09-19T03:30:00.000Z",
                            "2018-09-19T04:30:00.000Z",
                            "2018-09-19T05:30:00.000Z",
                            "2018-09-19T06:30:00.000Z"
                          ]
                        },
                        tooltip: {
                          x: { format: 'dd/MM/yy HH:mm' },
                        }
                      }).render();
                    });
                  </script>
                  <!-- Fin Graphique en courbes -->

                </div>
              </div>
            </div><!-- Fin Rapports -->

            <!-- Ventes Récentes -->
            <div class="col-12">
              <div class="card recent-sales overflow-auto">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filtrer</h6>
                    </li>
                    <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                    <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                    <li><a class="dropdown-item" href="#">Cette Année</a></li>
                  </ul>
                </div>

                <div class="card-body">
                  <h5 class="card-title">Ventes Récentes <span>| Aujourd'hui</span></h5>

                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Client</th>
                        <th scope="col">Médicament</th>
                        <th scope="col">Prix</th>
                        <th scope="col">Statut</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <th scope="row"><a href="#">#2457</a></th>
                        <td>Brandon Jacob</td>
                        <td><a href="#" class="text-primary">Paracétamol 500mg</a></td>
                        <td>64 FCFA</td>
                        <td><span class="badge bg-success">Validé</span></td>
                      </tr>
                      <tr>
                        <th scope="row"><a href="#">#2147</a></th>
                        <td>Bridie Kessler</td>
                        <td><a href="#" class="text-primary">Amoxicilline 250mg</a></td>
                        <td>47 FCFA</td>
                        <td><span class="badge bg-warning">En attente</span></td>
                      </tr>
                      <tr>
                        <th scope="row"><a href="#">#2049</a></th>
                        <td>Ashleigh Langosh</td>
                        <td><a href="#" class="text-primary">Ibuprofène 400mg</a></td>
                        <td>147 FCFA</td>
                        <td><span class="badge bg-success">Validé</span></td>
                      </tr>
                      <tr>
                        <th scope="row"><a href="#">#2644</a></th>
                        <td>Angus Grady</td>
                        <td><a href="#" class="text-primary">Metformine 500mg</a></td>
                        <td>67 FCFA</td>
                        <td><span class="badge bg-danger">Annulé</span></td>
                      </tr>
                      <tr>
                        <th scope="row"><a href="#">#2645</a></th>
                        <td>Raheem Lehner</td>
                        <td><a href="#" class="text-primary">Oméprazole 20mg</a></td>
                        <td>165 FCFA</td>
                        <td><span class="badge bg-success">Validé</span></td>
                      </tr>
                    </tbody>
                  </table>

                </div>
              </div>
            </div><!-- Fin Ventes Récentes -->

            <!-- Médicaments les Plus Vendus -->
            <div class="col-12">
              <div class="card top-selling overflow-auto">

                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filtrer</h6>
                    </li>
                    <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                    <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                    <li><a class="dropdown-item" href="#">Cette Année</a></li>
                  </ul>
                </div>

                <div class="card-body pb-0">
                  <h5 class="card-title">Médicaments les Plus Vendus <span>| Aujourd'hui</span></h5>

                  <table class="table table-borderless">
                    <thead>
                      <tr>
                        <th scope="col">Aperçu</th>
                        <th scope="col">Médicament</th>
                        <th scope="col">Prix</th>
                        <th scope="col">Vendus</th>
                        <th scope="col">Revenu</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <th scope="row"><a href="#"><img src="assets/img/logop1.png" alt=""></a></th>
                        <td><a href="#" class="text-primary fw-bold">Paracétamol 500mg</a></td>
                        <td>64 FCFA</td>
                        <td class="fw-bold">124</td>
                        <td>7 936 FCFA</td>
                      </tr>
                      <tr>
                        <th scope="row"><a href="#"><img src="assets/img/logoamoxil.png" alt=""></a></th>
                        <td><a href="#" class="text-primary fw-bold">Amoxicilline 250mg</a></td>
                        <td>46 FCFA</td>
                        <td class="fw-bold">98</td>
                        <td>4 508 FCFA</td>
                      </tr>
                      <tr>
                        <th scope="row"><a href="#"><img src="assets/img/logoIbu.png" alt=""></a></th>
                        <td><a href="#" class="text-primary fw-bold">Ibuprofène 400mg</a></td>
                        <td>59 FCFA</td>
                        <td class="fw-bold">74</td>
                        <td>4 366 FCFA</td>
                      </tr>
                      <tr>
                        <th scope="row"><a href="#"><img src="assets/img/logoMet.png" alt=""></a></th>
                        <td><a href="#" class="text-primary fw-bold">Metformine 500mg</a></td>
                        <td>32 FCFA</td>
                        <td class="fw-bold">63</td>
                        <td>2 016 FCFA</td>
                      </tr>
                      <tr>
                        <th scope="row"><a href="#"><img src="assets/img/logoOme.png" alt=""></a></th>
                        <td><a href="#" class="text-primary fw-bold">Oméprazole 20mg</a></td>
                        <td>79 FCFA</td>
                        <td class="fw-bold">41</td>
                        <td>3 239 FCFA</td>
                      </tr>
                    </tbody>
                  </table>

                </div>
              </div>
            </div><!-- Fin Médicaments les Plus Vendus -->

          </div>
        </div><!-- Fin Colonnes gauche -->

        <!-- Colonnes droite -->
        <div class="col-lg-4">

          <!-- Activité Récente -->
          <div class="card">
            <div class="filter">
              <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <li class="dropdown-header text-start">
                  <h6>Filtrer</h6>
                </li>
                <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                <li><a class="dropdown-item" href="#">Cette Année</a></li>
              </ul>
            </div>

            <div class="card-body">
              <h5 class="card-title">Activité Récente <span>| Aujourd'hui</span></h5>

              <div class="activity">

                <div class="activity-item d-flex">
                  <div class="activite-label">32 min</div>
                  <i class='bi bi-circle-fill activity-badge text-success align-self-start'></i>
                  <div class="activity-content">
                    Nouvelle vente enregistrée par <a href="#" class="fw-bold text-dark">Agent Diallo</a>
                  </div>
                </div>

                <div class="activity-item d-flex">
                  <div class="activite-label">56 min</div>
                  <i class='bi bi-circle-fill activity-badge text-danger align-self-start'></i>
                  <div class="activity-content">
                    Alerte stock faible : Paracétamol 500mg
                  </div>
                </div>

                <div class="activity-item d-flex">
                  <div class="activite-label">2 h</div>
                  <i class='bi bi-circle-fill activity-badge text-primary align-self-start'></i>
                  <div class="activity-content">
                    Commande fournisseur créée
                  </div>
                </div>

                <div class="activity-item d-flex">
                  <div class="activite-label">1 jour</div>
                  <i class='bi bi-circle-fill activity-badge text-info align-self-start'></i>
                  <div class="activity-content">
                    Livraison reçue de <a href="#" class="fw-bold text-dark">Pharmadis SA</a>
                  </div>
                </div>

                <div class="activity-item d-flex">
                  <div class="activite-label">2 jours</div>
                  <i class='bi bi-circle-fill activity-badge text-warning align-self-start'></i>
                  <div class="activity-content">
                    Médicament expiré retiré du stock
                  </div>
                </div>

                <div class="activity-item d-flex">
                  <div class="activite-label">4 sem.</div>
                  <i class='bi bi-circle-fill activity-badge text-muted align-self-start'></i>
                  <div class="activity-content">
                    Mise à jour des prix effectuée
                  </div>
                </div>

              </div>
            </div>
          </div><!-- Fin Activité Récente -->

          <!-- Rapport Budgétaire -->
          <div class="card">
            <div class="filter">
              <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <li class="dropdown-header text-start">
                  <h6>Filtrer</h6>
                </li>
                <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                <li><a class="dropdown-item" href="#">Cette Année</a></li>
              </ul>
            </div>

            <div class="card-body pb-0">
              <h5 class="card-title">Rapport Budgétaire <span>| Ce Mois</span></h5>

              <div id="budgetChart" style="min-height: 400px;" class="echart"></div>

              <script>
                document.addEventListener("DOMContentLoaded", () => {
                  echarts.init(document.querySelector("#budgetChart")).setOption({
                    legend: {
                      data: ['Budget Alloué', 'Dépenses Réelles']
                    },
                    radar: {
                      indicator: [
                        { name: 'Ventes',            max: 6500  },
                        { name: 'Administration',    max: 16000 },
                        { name: 'Informatique',      max: 30000 },
                        { name: 'Service Client',    max: 38000 },
                        { name: 'Développement',     max: 52000 },
                        { name: 'Marketing',         max: 25000 }
                      ]
                    },
                    series: [{
                      name: 'Budget vs Dépenses',
                      type: 'radar',
                      data: [
                        { value: [4200, 3000, 20000, 35000, 50000, 18000], name: 'Budget Alloué'    },
                        { value: [5000, 14000, 28000, 26000, 42000, 21000], name: 'Dépenses Réelles' }
                      ]
                    }]
                  });
                });
              </script>

            </div>
          </div><!-- Fin Rapport Budgétaire -->

          <!-- Trafic du Site -->
          <div class="card">
            <div class="filter">
              <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <li class="dropdown-header text-start">
                  <h6>Filtrer</h6>
                </li>
                <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                <li><a class="dropdown-item" href="#">Cette Année</a></li>
              </ul>
            </div>

            <div class="card-body pb-0">
              <h5 class="card-title">Trafic du Site <span>| Aujourd'hui</span></h5>

              <div id="trafficChart" style="min-height: 400px;" class="echart"></div>

              <script>
                document.addEventListener("DOMContentLoaded", () => {
                  echarts.init(document.querySelector("#trafficChart")).setOption({
                    tooltip: { trigger: 'item' },
                    legend: { top: '5%', left: 'center' },
                    series: [{
                      name: 'Source',
                      type: 'pie',
                      radius: ['40%', '70%'],
                      avoidLabelOverlap: false,
                      label: { show: false, position: 'center' },
                      emphasis: {
                        label: { show: true, fontSize: '18', fontWeight: 'bold' }
                      },
                      labelLine: { show: false },
                      data: [
                        { value: 1048, name: 'Moteur de Recherche' },
                        { value: 735,  name: 'Accès Direct'        },
                        { value: 580,  name: 'E-mail'              },
                        { value: 484,  name: 'Publicités'          },
                        { value: 300,  name: 'Vidéos'              }
                      ]
                    }]
                  });
                });
              </script>

            </div>
          </div><!-- Fin Trafic du Site -->

          <!-- Actualités & Mises à Jour -->
          <div class="card">
            <div class="filter">
              <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <li class="dropdown-header text-start">
                  <h6>Filtrer</h6>
                </li>
                <li><a class="dropdown-item" href="#">Aujourd'hui</a></li>
                <li><a class="dropdown-item" href="#">Ce Mois</a></li>
                <li><a class="dropdown-item" href="#">Cette Année</a></li>
              </ul>
            </div>

            <div class="card-body pb-0">
              <h5 class="card-title">Actualités &amp; Mises à Jour <span>| Aujourd'hui</span></h5>

              <div class="news">

                <div class="post-item clearfix">
                  <img src="assets/img/imgMG.png" alt="">
                  <h4><a href="#">Nouvelle réglementation sur les médicaments génériques</a></h4>
                  <p>Le ministère de la santé annonce de nouvelles directives concernant la distribution...</p>
                </div>

                <div class="post-item clearfix">
                  <img src="assets/img/imgAm.png" alt="">
                  <h4><a href="#">Rupture de stock nationale : Amoxicilline</a></h4>
                  <p>Une pénurie temporaire d'Amoxicilline est signalée dans plusieurs régions du pays...</p>
                </div>

                <div class="post-item clearfix">
                  <img src="assets/img/imgMJ.png" alt="">
                  <h4><a href="#">Mise à jour Gpharma v2.1 disponible</a></h4>
                  <p>La nouvelle version inclut des améliorations sur la gestion des stocks et les rapports...</p>
                </div>

                <div class="post-item clearfix">
                  <img src="assets/img/imgAm.png" alt="">
                  <h4><a href="#">Promotion fournisseur : Pharmadis SA</a></h4>
                  <p>Profitez de remises exceptionnelles sur les commandes passées avant fin du mois...</p>
                </div>

                <div class="post-item clearfix">
                  <img src="assets/img/imgRI.png" alt="">
                  <h4><a href="#">Alerte : médicaments proches de l'expiration</a></h4>
                  <p>12 références arrivent à expiration dans les 30 prochains jours. Veuillez vérifier...</p>
                </div>

              </div><!-- Fin actualités -->

            </div>
          </div><!-- Fin Actualités & Mises à Jour -->

        </div><!-- Fin Colonnes droite -->

      </div>
    </section>

  </main><!-- Fin #main -->
@endsection