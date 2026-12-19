package com.solverbd.billchallan.parcel;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.time.LocalDate;
import java.util.List;
import java.util.Optional;

public interface ParcelRepository extends JpaRepository<Parcel, Long> {

    @Query("select p from Parcel p join fetch p.party where p.id = :id")
    Optional<Parcel> findDetailedById(@Param("id") Long id);

    @Query(value = """
            select p from Parcel p join fetch p.party pt
            where (:search is null or lower(p.parcelNo) like lower(concat('%', :search, '%'))
                or lower(pt.name) like lower(concat('%', :search, '%'))
                or lower(coalesce(p.description,'')) like lower(concat('%', :search, '%')))
            and (:partyId is null or pt.id = :partyId)
            and (:status is null or p.status = :status)
            and (:from is null or p.parcelDate >= :from)
            and (:to is null or p.parcelDate <= :to)
            order by p.id desc
            """,
            countQuery = """
            select count(p) from Parcel p join p.party pt
            where (:search is null or lower(p.parcelNo) like lower(concat('%', :search, '%'))
                or lower(pt.name) like lower(concat('%', :search, '%'))
                or lower(coalesce(p.description,'')) like lower(concat('%', :search, '%')))
            and (:partyId is null or pt.id = :partyId)
            and (:status is null or p.status = :status)
            and (:from is null or p.parcelDate >= :from)
            and (:to is null or p.parcelDate <= :to)
            """)
    Page<Parcel> search(@Param("search") String search, @Param("partyId") Long partyId,
                        @Param("status") String status, @Param("from") LocalDate from,
                        @Param("to") LocalDate to, Pageable pageable);

    @Query("select p from Parcel p join fetch p.party pt where p.isActive = true and p.parcelDate between :from and :to order by p.parcelDate asc, p.id asc")
    List<Parcel> findAllBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);

    long countByStatus(String status);
}
