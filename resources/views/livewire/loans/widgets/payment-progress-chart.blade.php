<div class="flex-grow-1" wire:ignore>
    <div id="chart"></div>
</div>

@push('scripts')
    <script>
        $.ajax({
            type: "POST",
            url: "/loans/chart/borrower-payment-progress-chart/borrowers/{{ $borrowerId }}",
            data: {
                _token: $('input[name="_token"]').val()
            }
        }).done(function(data) {
            paymentProgressChart(data);
        });

        function paymentProgressChart(value) {
            var options = {
                chart: {
                    height: 280,
                    type: "radialBar",
                },

                series: [value],
                colors: ["#20E647"],
                plotOptions: {
                    radialBar: {
                        hollow: {
                            margin: 0,
                            size: "70%",
                            background: "#293450"
                        },
                        track: {
                            dropShadow: {
                                enabled: true,
                                top: 2,
                                left: 0,
                                blur: 4,
                                opacity: 0.15
                            }
                        },
                        dataLabels: {
                            name: {
                                offsetY: -10,
                                color: "#fff",
                                fontSize: "13px"
                            },
                            value: {
                                color: "#fff",
                                fontSize: "30px",
                                show: true
                            }
                        }
                    }
                },
                fill: {
                    type: "gradient",
                    gradient: {
                        shade: "dark",
                        type: "vertical",
                        gradientToColors: ["#87D4F9"],
                        stops: [0, 100]
                    }
                },
                stroke: {
                    lineCap: "round"
                },
                labels: ["Payment Progress"]
            };
            const chart = new ApexCharts(document.querySelector("#chart"), options);
            chart.render();
        }
    </script>
@endpush
