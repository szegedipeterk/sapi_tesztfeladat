<?php

namespace Service;

use Api\SalesAutopilotClient;
class AppService
{
    function handleListsPage(SalesAutopilotClient $client): array
    {
        return [
            VIEW_LISTS,
            [
                'lists' => $client->getLists(),
            ],
        ];
    }

    function handleSubscribersPage(SalesAutopilotClient $client, string $listId): array
    {
        $subscribers = $client->getSubscribers($listId);
        $filteredSubscribers = $this->filterSubscribers($subscribers['subscribers'] ?? [], $_GET);
        $sortedSubscribers = $this->sortSubscribers($filteredSubscribers, $_GET);

        $subscribers['subscribers'] = $sortedSubscribers;
        $subscribers['listId'] = $listId;

        return [
            VIEW_SUBSCRIBERS,
            [
                'subscribers' => $subscribers,
                'listId' => $listId,
            ],
        ];
    }

    function filterSubscribers(array $subscribers, array $filters): array
    {
        $emailFilter = strtolower(trim($filters['email'] ?? ''));
        $nameFilter = strtolower(trim($filters['name'] ?? ''));
        $statusFilter = $filters['status'] ?? '';

        return array_values(array_filter(
            $subscribers,
            static function (array $subscriber) use ($emailFilter, $nameFilter, $statusFilter): bool {
                if ($emailFilter !== '' && !str_contains(strtolower($subscriber['email'] ?? ''), $emailFilter)) {
                    return false;
                }

                if ($nameFilter !== '' && !str_contains($this->getSubscriberSearchName($subscriber), $nameFilter)) {
                    return false;
                }

                if ($statusFilter !== '' && (string)($subscriber['active'] ?? '') !== (string)$statusFilter) {
                    return false;
                }

                return true;
            }
        ));
    }

    function sortSubscribers(array $subscribers, array $query): array
    {
        $sortField = $query['sort'] ?? null;
        $direction = $query['dir'] ?? 'asc';

        if (!in_array($sortField, ['email', 'name', 'date'], true)) {
            return $subscribers;
        }

        $directionMultiplier = $direction === 'asc' ? 1 : -1;

        usort(
            $subscribers,
            function (array $left, array $right) use ($sortField, $directionMultiplier): int {
                $comparison = match ($sortField) {
                    'email' => strcmp($left['email'] ?? '', $right['email'] ?? ''),
                    'name' => strcmp($this->getSubscriberSortName($left), $this->getSubscriberSortName($right)),
                    'date' => strcmp($left['subdate'] ?? '', $right['subdate'] ?? ''),
                };

                return $comparison * $directionMultiplier;
            }
        );

        return $subscribers;
    }

    function getSubscriberSearchName(array $subscriber): string
    {
        return strtolower(trim(
            ($subscriber['mssys_firstname'] ?? '') . ' ' . ($subscriber['mssys_lastname'] ?? '')
        ));
    }

    function getSubscriberSortName(array $subscriber): string
    {
        return strtolower(trim(
            ($subscriber['mssys_firstname'] ?? '') . ($subscriber['mssys_lastname'] ?? '')
        ));
    }
}