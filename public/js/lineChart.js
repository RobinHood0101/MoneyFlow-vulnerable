/* datas */
const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun"];
const budget_array = [12, 25, 14, 18, 5, 20];

/* create chart */
const myChart = new Chart("myChart", {
    type: "line",
    data: {
        labels: months,
        datasets: [
            {
                label: "Budget",
                borderColor: "green",
                data: budget_array,
            },
        ],
    },
});
