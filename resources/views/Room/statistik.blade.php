<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Tempahan Bilik MdI') }}
        </h2>
    </x-slot>

    @if(session()->has('warning'))
        <div class="alert alert-warning">{{ session()->get('warning') }}</div>
    @endif

    @if(session()->has('success'))
        <div class="alert alert-success">{{ session()->get('success') }}</div>
    @endif

    <div class="Bar">
        @if (Auth::user()->hasRole('admin'))
        <button class="btn btn-outline-secondary btn-sm text-light float-right mb-3" data-toggle="modal" data-target="#carianTarikhModal">
            <i class="fa fa-search-o" style="font-size:14px;color:black">Statistik Penggunaan</i>
        </button>&nbsp;
        @endif
    </div>

    <div class="container">
        <br>
        <h3>Carta Perbandingan Tempahan Bilik ({{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }})</h3>

        @if($tasks->isEmpty())
            <p>TIADA REKOD TEMPAHAN BERDASARKAN JULAT TARIKH</p>
        @else
            <canvas id="bookingChart" width="300" height="120"></canvas>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('bookingChart').getContext('2d');
                
                const roomCount = {!! json_encode($chartData->count()) !!};
                const backgroundColors = Array(roomCount).fill('rgba(54, 162, 235, 0.5)');
                const borderColors = Array(roomCount).fill('rgba(54, 162, 235, 1)');

                const bookingChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($chartData->keys()) !!},
                        datasets: [{
                            label: 'Bilangan Tempahan',
                            data: {!! json_encode($chartData->values()) !!},
                            backgroundColor: backgroundColors,
                            borderColor: borderColors,
                            borderWidth: 1
                        }]
                    },
                    // Register the datalabels plugin
                    plugins: [ChartDataLabels],
                    options: {
                        responsive: true,
                        layout: {
                            padding: {
                                top: 25 // Adds extra space at the top so labels don't clip outside the chart
                            }
                        },
                        plugins: {
                            datalabels: {
                                anchor: 'end',      // Anchor the label to the top end of the bar
                                align: 'top',       // Position it above the anchor point
                                font: {
                                    weight: 'bold',
                                    size: 13
                                },
                                color: '#333333',   // Color of the total text
                                formatter: function(value) {
                                    return value;    // Shows the exact count value
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            });
        </script>
        @endif
    </div>
</x-app-layout>

<!-- Carian statistik -->
<div class="modal fade" id="carianTarikhModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Carian Tarikh Statistik</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="d-flex float-center mb-3" type="get" action="{{ route('statistik.Room') }}">
                    <table style="width: 100%; border-collapse: collapse;" border="0">
                        <tbody>
                            <tr>
                                <td style="width: 50%;">&nbsp;<input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control" title="Tarikh Mula" style="height:31px" required></td>
                                <td style="width: 50%;">&nbsp;<input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control" title="Tarikh Akhir" style="height:31px" required></td>
                            </tr>
                        </tbody>
                    </table>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-success btn-sm float-center mb-3" type="submit">Carian</button>
            </div>
            </form>
        </div>
    </div>
</div>
