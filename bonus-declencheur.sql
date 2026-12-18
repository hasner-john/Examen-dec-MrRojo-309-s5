CREATE TRIGGER IF NOT EXISTS reservation_sans_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
 AND EXISTS (
    SELECT 1
    FROM reservation r
    WHERE r.id_bungalow = NEW.id_bungalow
      AND r.statut = 'CONFIRMEE'
      AND NEW.arrivee < r.depart
      AND NEW.depart > r.arrivee
 )
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT');
END;
