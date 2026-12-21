<?php

namespace App\Controller\Admin;

use App\Service\LoanService;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

#[IsGranted('ROLE_ADMIN')]
final class MonthlyReportController extends AbstractController
{
    public function __construct(
        private LoanService $loanService,
        private ChartBuilderInterface $chartBuilder,
    ) {
    }

    #[AdminRoute('/monthly-report', name: 'monthly_report')]
    public function index(): Response
    {
        $chart = $this->chartBuilder->createChart(Chart::TYPE_LINE);
        $chart2 = $this->chartBuilder->createChart(Chart::TYPE_DOUGHNUT);

        $reportSummary = $this->loanService->getReportsSummary();

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
        $loansIssued = [];
        $interestPaid = [];

        foreach ($months as $index => $monthName) {
            $loansIssued[] = $this->loanService->getTotalLoansIssuedForMonth($index + 1);
            $interestPaid[] = $this->loanService->getTotalInterestPaidForMonth($index + 1);
        }

        $chart->setData([
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Loans Issued (R)',
                    'backgroundColor' => 'rgb(255, 99, 132)',
                    'borderColor' => 'rgb(255, 99, 132)',
                    'data' => $loansIssued,
                ],
                [
                    'label' => 'Interest Paid (R)',
                    'backgroundColor' => 'rgb(105, 99, 132)',
                    'borderColor' => 'rgb(105, 99, 132)',
                    'data' => $interestPaid,
                ],
            ],
        ]);

        $chart2->setData([
            'labels' => ['Interest', 'Principal'],
            'datasets' => [[
                'label' => 'Interest vs Principal Paid',
                'data' => [
                    $this->loanService->getTotalInterestCollected(),
                    $this->loanService->getTotalPrincipalCollected(),
                ],
                'backgroundColor' => [
                    'rgb(5, 59, 232)',
                    'rgb(14, 252, 35)',
                ],
                'hoverOffset' => 8,
            ]],
        ]);

        return $this->render('reports/monthyReport.html.twig', [
            'currentMonth' => date('F'),
            'chart' => $chart,
            'chart2' => $chart2,
            'reportSummary' => $reportSummary,
        ]);
    }
}
