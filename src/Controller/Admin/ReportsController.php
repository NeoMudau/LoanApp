<?php

namespace App\Controller\Admin;

use App\Service\LoanService;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class ReportsController extends AbstractController
{
    private LoanService $loanService;

    public function __construct(
        LoanService  $loanService,
    )
    {
        $this->loanService = $loanService;
    }
    
    #[AdminRoute('/reports', name: 'app_reports')]
    public function index(): Response
    {
        return $this->render('reports/index.html.twig', [
            'controller_name' => 'ReportsController',
        ]);
    }

    #[AdminRoute('/reports/overdue', name: 'overdue_loans')]
    public function generateOverdueLoansReport(): Response
    {
        return $this->render('reports/overdue.html.twig', [
            'controller_name' => 'ReportsController',
        ]);
    }

}
