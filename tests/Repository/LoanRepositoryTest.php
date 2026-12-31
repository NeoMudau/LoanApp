<?php

namespace App\Tests\Repository;

use App\Entity\Customer;
use App\Entity\Loan;
use App\Repository\LoanRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class LoanRepositoryTest extends KernelTestCase
{
    protected function setUp(): void
    {
        self::bootKernel();

        $connection = static::getContainer()
            ->get('doctrine')
            ->getConnection();

        $connection->beginTransaction();
    }

    protected function tearDown(): void
    {
        $connection = static::getContainer()
            ->get('doctrine')
            ->getConnection();

        if ($connection->isTransactionActive()) {
            $connection->rollBack();
        }

        parent::tearDown();
    }

    public function testOverdueLoanCountIsSpecificToCustomer(): void
    {

        $container = static::getContainer();
        $entityManager = $container->get('doctrine')->getManager();

        $customerA = (new Customer())
            ->setName('Test')
            ->setSurname('Customer A')
            ->setPhone('0711111111');

        $customerB = (new Customer())
            ->setName('Test')
            ->setSurname('Customer B')
            ->setPhone('0722222222');

        $entityManager->persist($customerA);
        $entityManager->persist($customerB);

        // Customer A gets 2 overdue loans.
        $this->createOverdueLoan($entityManager, $customerA);
        $this->createOverdueLoan($entityManager, $customerA);

        // Customer B gets 3 overdue loans.
        $this->createOverdueLoan($entityManager, $customerB);
        $this->createOverdueLoan($entityManager, $customerB);
        $this->createOverdueLoan($entityManager, $customerB);

        $entityManager->flush();

        $repository = $container->get(LoanRepository::class);

        self::assertSame(
            2,
            $repository->countOverdueLoansByCustomer($customerA)
        );

        self::assertSame(
            3,
            $repository->countOverdueLoansByCustomer($customerB)
        );
    }

    private function createOverdueLoan($entityManager, Customer $customer): void
    {
        $loan = (new Loan())
            ->setCustomerId($customer)
            ->setAmount(5000)
            ->setInterestPercent(10)
            ->setInterestAmount(500)
            ->setTotalPayback(5500)
            ->setBalanceRemaining(5500)
            ->setCreatedAt(new \DateTimeImmutable())
            ->setUpdatedAt(new \DateTimeImmutable())
            ->setClosingAt(new \DateTimeImmutable('+1 month'))
            ->setExtension(false)
            ->setLoanTermMonths(1)
            ->setStatus('OVERDUE');

        $entityManager->persist($loan);
    }
}
